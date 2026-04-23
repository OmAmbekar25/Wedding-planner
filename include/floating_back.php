<!-- Floating back button — self-contained, works on any page -->
<a href="<?= $floating_back_href ?? 'index.php' ?>"
   id="wmps-back-btn"
   style="position:fixed;top:84px;left:20px;z-index:9999;
          display:inline-flex;align-items:center;gap:6px;
          padding:8px 14px;border-radius:999px;
          background:#fff;color:#111827;text-decoration:none;
          border:1px solid #e5e7eb;box-shadow:0 4px 14px rgba(0,0,0,0.08);
          font-size:13px;font-weight:500;font-family:'Inter',system-ui,sans-serif;
          transition:all 200ms ease;">
    <i class="mdi mdi-arrow-left" style="font-size:16px;"></i> Back
</a>
<script>
(function(){
    var b=document.getElementById('wmps-back-btn');
    if(!b) return;
    b.onmouseover=function(){this.style.transform='translateX(-2px)';this.style.color='#6366f1';};
    b.onmouseout =function(){this.style.transform='';this.style.color='#111827';};
})();
</script>
