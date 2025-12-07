
<h2>Submissions Report</h2>
<form method="get">
    <label>From: <input type="date" name="from" value="<?=htmlspecialchars($_GET['from'] ?? '')?>"></label>
    <label>To: <input type="date" name="to" value="<?=htmlspecialchars($_GET['to'] ?? '')?>"></label>
    <label>User ID: <input type="text" name="user_id" value="<?=htmlspecialchars($_GET['user_id'] ?? '')?>"></label>
    <button type="submit">Filter</button>
</form>

<table border="1" cellpadding="6">
    <thead>
        <tr>
            <th>ID</th><th>Amount</th><th>Buyer</th><th>Receipt</th><th>Items</th><th>Email</th><th>IP</th><th>Note</th><th>City</th><th>Phone</th><th>Entry At</th><th>By</th><th>User</th><th>Created</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($submissions as $s): ?>
        <tr>
            <td><?=htmlspecialchars($s['id'])?></td>
            <td><?=htmlspecialchars($s['amount'])?></td>
            <td><?=htmlspecialchars($s['buyer'])?></td>
            <td><?=htmlspecialchars($s['receipt_id'])?></td>
            <td><?=htmlspecialchars($s['items'])?></td>
            <td><?=htmlspecialchars($s['buyer_email'])?></td>
            <td><?=htmlspecialchars($s['buyer_ip'])?></td>
            <td><?=htmlspecialchars($s['note'])?></td>
            <td><?=htmlspecialchars($s['city'])?></td>
            <td><?=htmlspecialchars($s['phone'])?></td>
            <td><?=htmlspecialchars($s['entry_at'])?></td>
            <td><?=htmlspecialchars($s['entry_by'])?></td>
            <td><?=htmlspecialchars($s['submitted_by'])?></td>
            <td><?=htmlspecialchars($s['created_at'])?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>