<?php
require_once __DIR__ . '/include/bootstrap.php';

$id = (int)($_GET['id'] ?? 0);
$venue = $id ? Venue::find_by_id($id) : null;
if (!$venue) { header('Location: venues.php'); exit; }

$booked = Venue::booked_dates($venue->id);
$page_title = $venue->name . ' — Wedded';
$active = 'venues';
include __DIR__ . '/include/header.php';
?>

<section class="section">
    <div class="container">
        <a href="venues.php" style="color:var(--text-muted);font-size:14px;display:inline-flex;align-items:center;gap:6px;margin-bottom:24px;">
            <i class="mdi mdi-arrow-left"></i> Back to venues
        </a>

        <div class="venue-hero fade-up">
            <img src="<?= htmlspecialchars($venue->image_url()) ?>" alt="<?= htmlspecialchars($venue->name) ?>">
            <div class="overlay">
                <h1><?= htmlspecialchars($venue->name) ?></h1>
                <p><?= htmlspecialchars($venue->tagline) ?></p>
            </div>
        </div>

        <div class="venue-grid">
            <div class="fade-up fade-up-1">
                <div class="panel" style="margin-bottom:24px;">
                    <h3>About this venue</h3>
                    <p style="color:var(--text-muted);"><?= nl2br(htmlspecialchars($venue->description)) ?></p>

                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-top:24px;">
                        <div>
                            <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:1.2px;">Capacity</div>
                            <div style="font-size:20px;font-weight:700;margin-top:4px;"><?= (int)$venue->capacity ?> guests</div>
                        </div>
                        <div>
                            <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:1.2px;">Per day</div>
                            <div style="font-size:20px;font-weight:700;margin-top:4px;"><?= htmlspecialchars($venue->price_formatted()) ?></div>
                        </div>
                        <div>
                            <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:1.2px;">Location</div>
                            <div style="font-size:14px;font-weight:500;margin-top:4px;color:var(--text);"><?= htmlspecialchars($venue->address) ?></div>
                        </div>
                    </div>
                </div>

                <?php if ($amenities = $venue->amenity_list()): ?>
                <div class="panel">
                    <h3>Amenities</h3>
                    <div class="amenities">
                        <?php foreach ($amenities as $a): ?>
                            <span class="amenity-chip"><i class="mdi mdi-check" style="color:var(--brand-1);"></i> <?= htmlspecialchars($a) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="fade-up fade-up-2">
                <div class="panel booking-sticky">
                    <h3>Check availability</h3>
                    <p style="color:var(--text-muted);font-size:13px;margin-bottom:16px;">Red dates are already taken. Pick any available date to request.</p>

                    <div class="avail-cal" id="avail-cal"></div>

                    <div id="selected-summary" style="display:none;margin-top:16px;padding:14px;background:var(--rose-soft);border-radius:12px;font-size:14px;">
                        <div style="font-weight:600;color:var(--brand-2);margin-bottom:4px;">Selected date</div>
                        <div id="selected-pretty" style="font-size:16px;font-weight:700;color:var(--text);"></div>
                    </div>

                    <form method="post" action="book.php" id="book-form" style="margin-top:16px;">
                        <input type="hidden" name="venue_id" value="<?= (int)$venue->id ?>">
                        <input type="hidden" name="wedding_date" id="wedding_date" value="">

                        <?php if (portal_is_logged_in()): ?>
                            <div class="form-group">
                                <label>Add a note for our planners (optional)</label>
                                <textarea name="note" class="form-control" rows="3" placeholder="Anything you'd like us to know — theme, guest count, special requests..."></textarea>
                            </div>
                            <button type="submit" id="book-btn" class="btn btn-primary btn-block" disabled>
                                <i class="mdi mdi-calendar-heart"></i> Select a date to request
                            </button>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary btn-block">Sign in to request this venue</a>
                            <div style="text-align:center;color:var(--text-muted);font-size:13px;margin-top:10px;">
                                New? <a href="signup.php">Create an account</a>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    const booked = <?= json_encode($booked) ?>; // array of 'YYYY-MM-DD' or free-form strings
    const bookedSet = new Set();
    booked.forEach(d => {
        if (!d) return;
        // Normalise — existing wedding_date is varchar; try to coerce to YYYY-MM-DD
        const m = String(d).match(/\d{4}-\d{2}-\d{2}/);
        if (m) bookedSet.add(m[0]);
    });

    const today = new Date();
    today.setHours(0,0,0,0);
    let viewYear = today.getFullYear();
    let viewMonth = today.getMonth();
    let selected = null;

    const cal    = document.getElementById('avail-cal');
    const btn    = document.getElementById('book-btn');
    const input  = document.getElementById('wedding_date');
    const summary= document.getElementById('selected-summary');
    const pretty = document.getElementById('selected-pretty');

    const MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    const DOW    = ['S','M','T','W','T','F','S'];

    function pad(n){ return String(n).padStart(2,'0'); }
    function fmt(d){ return d.getFullYear() + '-' + pad(d.getMonth()+1) + '-' + pad(d.getDate()); }

    function render() {
        const first = new Date(viewYear, viewMonth, 1);
        const last  = new Date(viewYear, viewMonth+1, 0);
        const startOffset = first.getDay();
        const daysInMonth = last.getDate();

        let html = '';
        html += '<div class="avail-head">';
        html += '  <button id="prev" aria-label="Prev">‹</button>';
        html += '  <span>' + MONTHS[viewMonth] + ' ' + viewYear + '</span>';
        html += '  <button id="next" aria-label="Next">›</button>';
        html += '</div>';
        html += '<div class="avail-grid">';
        for (const d of DOW) { html += '<div class="avail-dow">' + d + '</div>'; }
        for (let i = 0; i < startOffset; i++) { html += '<div class="avail-day empty"></div>'; }
        for (let day = 1; day <= daysInMonth; day++) {
            const d = new Date(viewYear, viewMonth, day);
            const iso = fmt(d);
            const isPast = d < today;
            const isBooked = bookedSet.has(iso);
            const isSelected = selected === iso;
            let cls = 'avail-day';
            if (isPast) cls += ' past';
            else if (isBooked) cls += ' booked';
            else cls += ' available';
            if (isSelected) cls += ' selected';
            html += '<div class="' + cls + '" data-iso="' + iso + '">' + day + '</div>';
        }
        const totalCells = startOffset + daysInMonth;
        const trailing = (7 - (totalCells % 7)) % 7;
        for (let i = 0; i < trailing; i++) { html += '<div class="avail-day empty"></div>'; }
        html += '</div>';
        html += '<div class="avail-legend">';
        html += '  <span><span class="dot" style="background:var(--rose-soft);border:1px solid var(--border);"></span>Available</span>';
        html += '  <span><span class="dot" style="background:#fee2e2;"></span>Booked</span>';
        html += '  <span><span class="dot" style="background:var(--brand-grad);"></span>Your pick</span>';
        html += '</div>';

        cal.innerHTML = html;

        cal.querySelector('#prev').addEventListener('click', () => {
            viewMonth--; if (viewMonth < 0) { viewMonth = 11; viewYear--; } render();
        });
        cal.querySelector('#next').addEventListener('click', () => {
            viewMonth++; if (viewMonth > 11) { viewMonth = 0; viewYear++; } render();
        });
        cal.querySelectorAll('.avail-day.available, .avail-day.selected').forEach(el => {
            el.addEventListener('click', () => {
                selected = el.getAttribute('data-iso');
                if (input) input.value = selected;
                if (summary && pretty) {
                    summary.style.display = 'block';
                    pretty.textContent = new Date(selected).toLocaleDateString('en-IN', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
                }
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="mdi mdi-calendar-heart"></i> Request ' + pretty.textContent;
                }
                render();
            });
        });
    }

    render();
})();
</script>

<?php include __DIR__ . '/include/footer.php'; ?>
