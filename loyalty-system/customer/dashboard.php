<?php require_once __DIR__.'/../includes/functions.php';customer_only();$id=$_SESSION['customer_id'];$s=db()->prepare('SELECT full_name,points_balance FROM customers WHERE customer_id=?');$s->execute([$id]);$u=$s->fetch();$s=db()->prepare("SELECT COUNT(*) scans,COALESCE(SUM(points_earned),0) earned FROM scan_transactions WHERE customer_id=? AND scan_status='success'");$s->execute([$id]);$stats=$s->fetch();$s=db()->prepare("SELECT p.product_name,t.points_earned,t.scanned_at FROM scan_transactions t LEFT JOIN qr_codes q ON q.qr_id=t.qr_id LEFT JOIN products p ON p.product_id=q.product_id WHERE t.customer_id=? AND t.scan_status='success' ORDER BY t.scanned_at DESC LIMIT 8");$s->execute([$id]);$rows=$s->fetchAll();page_header('Customer Dashboard');?><h2>Welcome, <?=e($u['full_name'])?></h2>
<div class="row g-3 my-2"><div class="col-md-4"><div class="card p-4"><div>Available points</div>
<div class="stat"><?=e($u['points_balance'])?></div></div></div><div class="col-md-4"><div class="card p-4">
    <div>Successful scans</div><div class="stat"><?=e($stats['scans'])?></div></div></div>
    <div class="col-md-4"><div class="card p-4"><div>Total points earned</div><div class="stat">
<?=e($stats['earned'])?></div></div></div></div>
<a class="btn btn-primary btn-lg my-3" href="scan.php">Scan Product QR Code</a>
<a class="btn btn-outline-primary btn-lg my-3" href="rewards.php">View Rewards</a>
<div class="card p-4 mt-3">
            <h4>Recent scan history</h4><div class="table-responsive"><table class="table"><tr><th>Product</th><th>Points</th><th>Date</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['product_name']??'Product')?></td><td><?=e($r['points_earned'])?></td><td><?=e($r['scanned_at'])?></td></tr><?php endforeach;?></table></div><a href="history.php">View full history</a></div><?php page_footer();?>
