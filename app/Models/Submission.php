<?php
namespace App\Models;

use PDO;

class Submission
{
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function create(array $data)
    {
        $sql = "INSERT INTO submissions
            (amount,buyer,receipt_id,items,buyer_email,buyer_ip,note,city,phone,hash_key,entry_at,entry_by,entry_user_id)
            VALUES
            (:amount,:buyer,:receipt_id,:items,:buyer_email,:buyer_ip,:note,:city,:phone,:hash_key,:entry_at,:entry_by,:entry_user_id)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'amount'=>$data['amount'],
            'buyer'=>$data['buyer'],
            'receipt_id'=>$data['receipt_id'],
            'items'=>$data['items'],
            'buyer_email'=>$data['buyer_email'],
            'buyer_ip'=>$data['buyer_ip'],
            'note'=>$data['note'],
            'city'=>$data['city'],
            'phone'=>$data['phone'],
            'hash_key'=>$data['hash_key'],
            'entry_at'=>$data['entry_at'],
            'entry_by'=>$data['entry_by'],
            'entry_user_id'=>$data['entry_user_id']
        ]);
        return $this->pdo->lastInsertId();
    }

    public function getAllFiltered($from = null, $to = null, $userId = null)
    {
        $sql = "SELECT s.*, u.name as submitted_by FROM submissions s LEFT JOIN users u ON s.entry_user_id = u.id WHERE 1=1";
        $params = [];
        if ($from) { $sql .= " AND entry_at >= :from"; $params['from'] = $from; }
        if ($to) { $sql .= " AND entry_at <= :to"; $params['to'] = $to; }
        if ($userId) { $sql .= " AND entry_user_id = :uid"; $params['uid'] = $userId; }
        $sql .= " ORDER BY created_at DESC LIMIT 1000";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}