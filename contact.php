<?php $page_title = 'Contact — WMPS'; $active = 'contact'; include 'include/marketing_head.php'; ?>

<section class="page-hero">
    <div class="container">
        <div class="fade-up" style="color:var(--brand-1);font-weight:600;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:10px;">Get in touch</div>
        <h1 class="fade-up fade-up-1">We'd love to hear from you.</h1>
        <p class="fade-up fade-up-2">Whether you're planning a grand affair or a quiet ceremony, a planner will reply within one working day.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:1100px;">
        <div class="grid grid-3" style="gap:18px;margin-bottom:48px;">
            <div class="fade-up fade-up-1" style="background:#fff;padding:28px;border-radius:16px;border:1px solid var(--border);text-align:center;">
                <div style="width:52px;height:52px;border-radius:14px;background:#eef2ff;color:#6366f1;display:grid;place-items:center;font-size:24px;margin:0 auto 14px;"><i class="mdi mdi-map-marker-outline"></i></div>
                <h3 style="margin:0 0 6px;font-size:17px;">Visit us</h3>
                <p style="color:var(--text-muted);font-size:14px;line-height:1.6;margin:0;">
                    14, Hill Road, Bandra West,<br>
                    Mumbai, Maharashtra 400050
                </p>
            </div>
            <div class="fade-up fade-up-2" style="background:#fff;padding:28px;border-radius:16px;border:1px solid var(--border);text-align:center;">
                <div style="width:52px;height:52px;border-radius:14px;background:#fce7f3;color:#ec4899;display:grid;place-items:center;font-size:24px;margin:0 auto 14px;"><i class="mdi mdi-phone-outline"></i></div>
                <h3 style="margin:0 0 6px;font-size:17px;">Call or WhatsApp</h3>
                <p style="color:var(--text-muted);font-size:14px;line-height:1.6;margin:0;">
                    +91 98765 43210<br>
                    Mon – Sat, 10 AM – 8 PM IST
                </p>
            </div>
            <div class="fade-up fade-up-3" style="background:#fff;padding:28px;border-radius:16px;border:1px solid var(--border);text-align:center;">
                <div style="width:52px;height:52px;border-radius:14px;background:#d1fae5;color:#10b981;display:grid;place-items:center;font-size:24px;margin:0 auto 14px;"><i class="mdi mdi-email-outline"></i></div>
                <h3 style="margin:0 0 6px;font-size:17px;">Email us</h3>
                <p style="color:var(--text-muted);font-size:14px;line-height:1.6;margin:0;">
                    hello@wmps.in<br>
                    planners@wmps.in
                </p>
            </div>
        </div>

        <div class="grid grid-2" style="gap:32px;align-items:stretch;">
            <div class="fade-up" style="background:#fff;padding:34px;border-radius:18px;border:1px solid var(--border);">
                <h2 style="font-family:'Playfair Display',serif;font-size:28px;margin:0 0 8px;">Send us a message</h2>
                <p style="color:var(--text-muted);font-size:14px;margin:0 0 22px;">We reply within 24 hours, usually sooner.</p>

                <form method="post" action="#">
                    <div class="form-group">
                        <label>Your name</label>
                        <input type="text" name="name" class="form-control" placeholder="Jane Doe" required>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="you@email.com" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="tel" name="phone" class="form-control" placeholder="+91 ...">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Tell us about your wedding</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Theme, date range, guest count — whatever comes to mind." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="mdi mdi-send"></i> Send message</button>
                </form>
            </div>

            <div class="fade-up fade-up-1" style="border-radius:18px;overflow:hidden;border:1px solid var(--border);min-height:480px;">
                <iframe
                    src="https://www.google.com/maps?q=Bandra+West+Mumbai&output=embed"
                    style="width:100%;height:100%;border:0;min-height:480px;"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

<?php include 'include/marketing_foot.php'; ?>
