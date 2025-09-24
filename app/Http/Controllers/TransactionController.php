<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TransactionController extends Controller
{
    public function index()
    {
        $transaction = Transaction::all();
        return response()->json(["success" => true, "data" => $transaction], 200);
    }

    public function getById($id)
    {
        try {
            $transaction = Transaction::findOrFail($id);
            return response()->json(["success" => true, "data" => $transaction], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(["success" => false, "message" => "Transaction not found"], 404);
        } catch (\Exception $e) {
            return response()->json(["success" => false, "error" => $e->getMessage()], 500);
        }
    }

    public function getTransactionsByUserId($id)
    {
        try {
            User::findOrFail($id);
            $transactions = Transaction::where('sender_id', $id)->orWhere('receiver_id', $id)->latest()->get();

            return response()->json(["success" => true, "data" => $transactions], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(["success" => false, "message" => "User not found"], 404);
        } catch (\Exception $e) {
            return response()->json(["success" => false, "error" => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                "sender_id" => "required|integer",
                "receiver_id" => "required|integer",
                "amount" => "required|numeric|min:0"
            ]);

            $sender = User::findOrFail($request["sender_id"]);
            $receiver = User::findOrFail($request["receiver_id"]);
            
            // Checking sender's type
            if ($sender->type == 'merchant') {
                return response()->json(["success" => false, "message" => "Merchants can't send, only receive"], 422);
            }
            
            // Checking sender's balance
            if ($sender->balance < $request["amount"]) {
                return response()->json(["success" => false, "message" => "Not enough balance"], 422);
            }

            
            $transaction = DB::transaction(function() use ($data, $sender, $receiver) {
                
                $sender_balance_after = $sender->balance - $data['amount'];
                $receiver_balance_after = $receiver->balance + $data['amount'];

                $transaction = Transaction::create([
                    "sender_id" => $data["sender_id"],
                    "receiver_id" => $data["receiver_id"],
                    "amount" => $data["amount"],
                    "sender_balance_after" => $sender_balance_after,
                    "receiver_balance_after" => $receiver_balance_after
                ]);

                $sender->balance = $sender_balance_after;
                $sender->save();

                $receiver->balance = $receiver_balance_after;
                $receiver->save();

                return $transaction;
            });

            return response()->json(["success" => true, "data" => $transaction], 201);
        } catch (ModelNotFoundException $e) {
            return response()->json(["success" => false, "message" => "User not found"], 404);
        } catch (\Exception $e) {
            return response()->json(["success" => false, "error" => $e->getMessage()], 500);
        }
    }
}
