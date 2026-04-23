<?php $page_title = 'About — WMPS'; $active = 'about'; include 'include/marketing_head.php'; ?>

<section class="page-hero">
    <div class="container">
        <div class="fade-up" style="color:var(--brand-1);font-weight:600;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:10px;">About WMPS</div>
        <h1 class="fade-up fade-up-1">A planner's workspace — reimagined.</h1>
        <p class="fade-up fade-up-2">We built WMPS because the best weddings are the ones where everyone, including the planner, gets to be present.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:1000px;">
        <div class="grid grid-2" style="gap:48px;align-items:center;">
            <div class="fade-up">
                <img src="images/logo/front.jpg" onerror="this.src='https://images.unsplash.com/photo-1519741497674-611481863552?w=800';" style="width:100%;border-radius:20px;box-shadow:0 20px 50px rgba(0,0,0,0.12);" alt="">
            </div>
            <div class="fade-up fade-up-1">
                <h2 style="font-family:'Playfair Display',serif;font-size:36px;margin:0 0 16px;">Our story</h2>
                <p style="color:var(--text-muted);font-size:15px;line-height:1.8;">
                    WMPS started in 2019 in a small studio in Mumbai, after our founder Ayesha Kapoor watched her sister's wedding nearly unravel over a lost vendor spreadsheet.
                </p>
                <p style="color:var(--text-muted);font-size:15px;line-height:1.8;">
                    Six years and more than 500 weddings later, WMPS is the platform planners quietly run their best days on — a single place for bookings, venues, calendars, guest lists, and budgets. We stay small on purpose: every couple's details pass through a real human.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background:var(--surface-2);">
    <div class="container">
        <div style="text-align:center;max-width:620px;margin:0 auto 48px;">
            <h2 class="fade-up" style="font-family:'Playfair Display',serif;font-size:36px;margin:0 0 10px;">What we believe</h2>
            <p class="fade-up fade-up-1" style="color:var(--text-muted);">Three principles that shape every feature we ship.</p>
        </div>
        <div class="grid grid-3">
            <div class="fade-up fade-up-1" style="background:#fff;padding:32px 26px;border-radius:18px;border:1px solid var(--border);">
                <div style="width:54px;height:54px;border-radius:14px;background:#eef2ff;color:#6366f1;display:grid;place-items:center;font-size:26px;margin-bottom:18px;"><i class="mdi mdi-heart-outline"></i></div>
                <h3 style="margin:0 0 10px;">Human first, software second</h3>
                <p style="color:var(--text-muted);font-size:14px;line-height:1.7;margin:0;">Tools should disappear into the background. Our planners only reach for a screen when something truly needs attention.</p>
            </div>
            <div class="fade-up fade-up-2" style="background:#fff;padding:32px 26px;border-radius:18px;border:1px solid var(--border);">
                <div style="width:54px;height:54px;border-radius:14px;background:#fce7f3;color:#ec4899;display:grid;place-items:center;font-size:26px;margin-bottom:18px;"><i class="mdi mdi-shield-check-outline"></i></div>
                <h3 style="margin:0 0 10px;">Transparent pricing</h3>
                <p style="color:var(--text-muted);font-size:14px;line-height:1.7;margin:0;">Every venue, package, and add-on is listed with a final price. No "call for a quote" games, no day-before surprises.</p>
            </div>
            <div class="fade-up fade-up-3" style="background:#fff;padding:32px 26px;border-radius:18px;border:1px solid var(--border);">
                <div style="width:54px;height:54px;border-radius:14px;background:#d1fae5;color:#10b981;display:grid;place-items:center;font-size:26px;margin-bottom:18px;"><i class="mdi mdi-clock-fast"></i></div>
                <h3 style="margin:0 0 10px;">Reply within 24 hours</h3>
                <p style="color:var(--text-muted);font-size:14px;line-height:1.7;margin:0;">Every request sent through WMPS gets a human response within a single working day — often much faster.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="text-align:center;max-width:620px;margin:0 auto 48px;">
            <h2 class="fade-up" style="font-family:'Playfair Display',serif;font-size:36px;margin:0 0 10px;">Meet the team</h2>
            <p class="fade-up fade-up-1" style="color:var(--text-muted);">Small team, obsessed with detail.</p>
        </div>
        <div class="grid grid-3" style="max-width:900px;margin:0 auto;">
            <?php
                $team = [
                    ['name'=>'Ayesha Kapoor',   'role'=>'Founder &amp; Lead Planner', 'bio'=>'12 years planning weddings across Mumbai, Udaipur, and Goa.', 'img'=>'https://i.pravatar.cc/240?img=47'],
                    ['name'=>'Rohan Mehta',     'role'=>'Head of Venues',             'bio'=>'Former hotelier; knows every rooftop from Bandra to Bengaluru.', 'img'=>'https://i.pravatar.cc/240?img=11'],
                    ['name'=>'Priya Nair',      'role'=>'Client Experience',          'bio'=>'The calm voice on the other end of every WhatsApp message.', 'img'=>'https://i.pravatar.cc/240?img=44'],
                ];
                foreach ($team as $i => $m):
            ?>
                <div class="fade-up fade-up-<?= $i+1 ?>" style="text-align:center;">
                    <img src="<?= $m['img'] ?>" style="width:120px;height:120px;border-radius:50%;object-fit:cover;box-shadow:0 10px 30px rgba(0,0,0,0.12);margin-bottom:16px;" alt="">
                    <h3 style="margin:0 0 4px;"><?= $m['name'] ?></h3>
                    <div style="color:var(--brand-1);font-size:13px;font-weight:600;margin-bottom:8px;"><?= $m['role'] ?></div>
                    <p style="color:var(--text-muted);font-size:13px;line-height:1.6;margin:0;"><?= $m['bio'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" style="background:var(--surface-2);">
    <div class="container" style="max-width:1000px;">
        <div style="text-align:center;max-width:620px;margin:0 auto 48px;">
            <h2 class="fade-up" style="font-family:'Playfair Display',serif;font-size:36px;margin:0 0 10px;">By the numbers</h2>
        </div>
        <div class="grid grid-4">
            <?php
                $stats = [
                    ['500+',    'Weddings planned'],
                    ['50+',     'Partner venues'],
                    ['24 h',    'Avg response'],
                    ['98%',     'Couple rating'],
                ];
                foreach ($stats as $i => $s):
            ?>
                <div class="fade-up fade-up-<?= min($i+1,4) ?>" style="background:#fff;padding:26px 18px;border-radius:16px;text-align:center;border:1px solid var(--border);">
                    <div style="font-family:'Playfair Display',serif;font-size:34px;font-weight:700;background:linear-gradient(135deg,#6366f1,#ec4899);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;"><?= $s[0] ?></div>
                    <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1.2px;margin-top:4px;"><?= $s[1] ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:900px;text-align:center;">
        <h2 class="fade-up" style="font-family:'Playfair Display',serif;font-size:36px;margin:0 0 18px;">Let's plan something beautiful.</h2>
        <p class="fade-up fade-up-1" style="color:var(--text-muted);font-size:16px;margin-bottom:28px;">Whether you're ready to book or just exploring, we're here.</p>
        <div class="fade-up fade-up-2" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="contact.php"      class="btn btn-primary"><i class="mdi mdi-email-outline"></i> Contact a planner</a>
            <a href="portal/login.php" class="btn btn-outline">Sign in to plan</a>
        </div>
    </div>
</section>

<?php include 'include/marketing_foot.php'; ?>
