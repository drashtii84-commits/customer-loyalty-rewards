<?php
require_once __DIR__.'/includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
if(empty($_SESSION['customer_id'])){http_response_code(401);echo json_encode(['success'=>false,'message'=>'Please log in before redeeming a product code.']);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['success'=>false,'message'=>'Invalid request method.']);exit;}
$token=trim($_POST['code']??'');if(strlen($token)<20||strlen($token)>200){echo json_encode(['success'=>false,'message'=>'Invalid QR code.']);exit;}
$pdo=db();$hash=hash('sha256',$token);$customer=(int)$_SESSION['customer_id'];
try{
 $pdo->beginTransaction();
 $s=$pdo->prepare("SELECT q.qr_id,q.status,q.product_id,p.product_name,p.reward_points,p.status product_status FROM qr_codes q JOIN products p ON p.product_id=q.product_id WHERE q.token_hash=? FOR UPDATE");
 $s->execute([$hash]);$q=$s->fetch();
 if(!$q){$pdo->rollBack();echo json_encode(['success'=>false,'message'=>'This QR code is not recognised.']);exit;}
 if($q['status']!=='unused'){$pdo->prepare("INSERT INTO scan_transactions(customer_id,qr_id,points_earned,scan_status,rejection_reason) VALUES(?,?,0,'rejected','Already redeemed')")->execute([$customer,$q['qr_id']]);$pdo->commit();echo json_encode(['success'=>false,'message'=>'This QR code has already been redeemed. No points were awarded.']);exit;}
 if($q['product_status']!=='active'){$pdo->rollBack();echo json_encode(['success'=>false,'message'=>'This product is inactive and is not eligible for rewards.']);exit;}
 $c=$pdo->prepare("SELECT status FROM customers WHERE customer_id=? FOR UPDATE");$c->execute([$customer]);$cu=$c->fetch();if(!$cu||$cu['status']!=='active'){$pdo->rollBack();echo json_encode(['success'=>false,'message'=>'Your account is inactive.']);exit;}
 $points=(int)$q['reward_points'];
 $pdo->prepare("UPDATE qr_codes SET status='redeemed',redeemed_by=?,redeemed_at=NOW() WHERE qr_id=? AND status='unused'")->execute([$customer,$q['qr_id']]);
 $pdo->prepare("UPDATE customers SET points_balance=points_balance+? WHERE customer_id=?")->execute([$points,$customer]);
 $pdo->prepare("INSERT INTO scan_transactions(customer_id,qr_id,points_earned,scan_status) VALUES(?,?,?,'success')")->execute([$customer,$q['qr_id'],$points]);
 $pdo->prepare("INSERT INTO points_transactions(customer_id,transaction_type,points,reference_id,description) VALUES(?,'earn',?,?,?)")->execute([$customer,$points,$q['qr_id'],'QR scan: '.$q['product_name']]);
 $pdo->commit();echo json_encode(['success'=>true,'message'=>'Congratulations! You received '.$points.' reward points for '.$q['product_name'].'.']);
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();http_response_code(500);echo json_encode(['success'=>false,'message'=>'The scan could not be processed. Please try again.']);}
