(() => {
 const start=document.getElementById('start-scan'),stop=document.getElementById('stop-scan'),msg=document.getElementById('scan-message');
 if(!start)return;let scanner=null,locked=false;
 const message=(t,cls='info')=>msg.innerHTML='<div class="alert alert-'+cls+'">'+t+'</div>';
 start.addEventListener('click',async()=>{
  if(!window.Html5Qrcode){message('QR scanner library could not load. Check your internet connection.','danger');return;}
  locked=false;scanner=new Html5Qrcode('reader');start.disabled=true;stop.disabled=false;
  try{await scanner.start({facingMode:'environment'},{fps:10,qrbox:{width:250,height:250}},async decoded=>{
    if(locked)return;locked=true;try{await scanner.stop();}catch(e){}
    let token=decoded;try{const u=new URL(decoded);token=u.searchParams.get('code')||decoded;}catch(e){}
    if(!token||token.length>200){message('This QR code does not contain a valid code.','danger');start.disabled=false;stop.disabled=true;locked=false;return;}
    message('QR code detected. Verifying…','info');
    const form=new URLSearchParams({code:token});
    const response=await fetch('../verify.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:form});
    const data=await response.json();message(data.message,data.success?'success':'warning');
    if(data.success)setTimeout(()=>location.href='dashboard.php',1800);else{start.disabled=false;stop.disabled=true;locked=false;}
  });}catch(err){message('Could not start the camera. Check browser camera permission and use HTTPS (or localhost). '+String(err),'danger');start.disabled=false;stop.disabled=true;}
 });
 stop.addEventListener('click',async()=>{if(scanner){try{await scanner.stop();}catch(e){}try{scanner.clear();}catch(e){}}start.disabled=false;stop.disabled=true;message('Camera stopped.');});
})();