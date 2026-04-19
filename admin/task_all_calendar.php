<?php include 'include/init.php'; ?>
<?php
    if (!isset($_SESSION['id'])) { redirect_to("../"); }
    require_once __DIR__ . '/include/pdo.php';

    $bdd = app_pdo();
    $events = $bdd->query("SELECT id, title, location, start, end, color FROM events")->fetchAll();
    $bookings = $bdd->query(
        "SELECT b.booking_id, b.bride, b.groom
         FROM tblweddingbook b
         ORDER BY b.booking_id DESC"
    )->fetchAll();

    $users_profile = Users::find_by_id($_SESSION['id']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Task Calendar — WPMS Admin</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
    <link href="calendar/fullcalendar.min.css" rel="stylesheet">
    <link href="calendar/fullcalendar.print.min.css" rel="stylesheet" media="print">

    <style>
        .calendar-panel { background:#fff; border:1px solid var(--border); border-radius:var(--radius); padding:24px; box-shadow:var(--shadow-xs); }

        /* FullCalendar skin polish */
        .fc-toolbar h2 { font-size:20px; font-weight:700; color:var(--text); letter-spacing:-0.02em; }
        .fc-button, .fc button {
            background:var(--surface-2) !important;
            border:1px solid var(--border) !important;
            color:var(--text) !important;
            text-shadow:none !important;
            border-radius:10px !important;
            padding:6px 14px !important;
            font-size:13px !important;
            font-weight:500 !important;
            box-shadow:none !important;
            transition:all 200ms var(--ease);
        }
        .fc-button:hover, .fc button:hover { transform:translateY(-1px); box-shadow:var(--shadow-sm); }
        .fc-state-active, .fc-button.fc-state-active, .fc button.fc-state-active {
            background:var(--brand-grad) !important; color:#fff !important; border-color:transparent !important;
            box-shadow:0 4px 10px rgba(99,102,241,0.3) !important;
        }
        .fc-day-header { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:1.2px; color:var(--text-muted); padding:10px 6px !important; background:var(--surface-2); }
        .fc-day-number { font-size:12px; color:var(--text-muted); padding:6px 8px !important; }
        .fc-today { background:rgba(99,102,241,0.06) !important; }
        .fc-event {
            border:none !important;
            border-radius:6px !important;
            padding:2px 6px !important;
            font-size:12px !important;
            font-weight:500 !important;
            box-shadow:0 2px 6px rgba(0,0,0,0.08);
            cursor:pointer;
            transition:transform 180ms var(--ease);
        }
        .fc-event:hover { transform:translateY(-1px); }
        .fc-title { font-weight:600; }
        .fc-unthemed td, .fc-unthemed th { border-color:var(--border) !important; }

        .calendar-legend { display:flex; flex-wrap:wrap; gap:14px; margin-bottom:18px; font-size:12px; color:var(--text-muted); }
        .legend-dot { display:inline-block; width:10px; height:10px; border-radius:50%; margin-right:6px; vertical-align:middle; }

        .modal-content { border:none !important; border-radius:var(--radius) !important; box-shadow:var(--shadow-lg) !important; overflow:hidden; }
        .modal-header { background:var(--brand-grad); color:#fff; border:none; padding:18px 22px; }
        .modal-header .close { color:#fff; opacity:0.9; text-shadow:none; font-size:24px; }
        .modal-header .modal-title { font-weight:600; }
        .modal-body { padding:22px; }
        .modal-body label { font-size:12px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:1px; margin-bottom:6px; }
        .modal-footer { border-top:1px solid var(--border); padding:14px 22px; }
    </style>
</head>
<body>

<?php include_once 'include/sidebar.php'; ?>

    <div class="page-header fade-up">
        <div>
            <h1>Task Calendar</h1>
            <div class="muted">Manage wedding events, milestones, and appointments. Drag to reschedule, double-click to edit.</div>
        </div>
        <div>
            <button type="button" class="btn btn-primary" onclick="openAddModal()">
                <i class="mdi mdi-plus"></i> New Event
            </button>
        </div>
    </div>

    <div class="calendar-panel fade-up">
        <div class="calendar-legend">
            <span><span class="legend-dot" style="background:#0071c5;"></span>Dark blue</span>
            <span><span class="legend-dot" style="background:#40E0D0;"></span>Turquoise</span>
            <span><span class="legend-dot" style="background:#008000;"></span>Green</span>
            <span><span class="legend-dot" style="background:#FFD700;"></span>Yellow</span>
            <span><span class="legend-dot" style="background:#FF8C00;"></span>Orange</span>
            <span><span class="legend-dot" style="background:#FF0000;"></span>Red</span>
        </div>
        <div id="calendar"></div>
    </div>

    <!-- Add Event Modal -->
    <div class="modal fade" id="ModalAdd" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="POST" action="task_event_save.php">
                    <div class="modal-header">
                        <h4 class="modal-title"><i class="mdi mdi-calendar-plus"></i> Add Event</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Couple</label>
                            <select class="form-control" name="booking_id" required>
                                <option value="">— Select a booking —</option>
                                <?php foreach ($bookings as $b): ?>
                                    <option value="<?= (int)$b['booking_id']; ?>">
                                        <?= htmlspecialchars($b['bride'] . ' + ' . $b['groom']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Rehearsal Dinner" required>
                        </div>
                        <div class="form-group">
                            <label>Location</label>
                            <input type="text" name="location" class="form-control" placeholder="Venue or address">
                        </div>
                        <div class="form-group">
                            <label>Color</label>
                            <select name="color" class="form-control" required>
                                <option value="">Choose color</option>
                                <option style="color:#0071c5;" value="#0071c5">● Dark blue</option>
                                <option style="color:#40E0D0;" value="#40E0D0">● Turquoise</option>
                                <option style="color:#008000;" value="#008000">● Green</option>
                                <option style="color:#FFD700;" value="#FFD700">● Yellow</option>
                                <option style="color:#FF8C00;" value="#FF8C00">● Orange</option>
                                <option style="color:#FF0000;" value="#FF0000">● Red</option>
                                <option style="color:#000;" value="#000">● Black</option>
                            </select>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Start</label>
                                <input type="text" name="start" id="addStart" class="form-control" readonly required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>End</label>
                                <input type="text" name="end" id="addEnd" class="form-control" readonly required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Event</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Event Modal -->
    <div class="modal fade" id="ModalEdit" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="POST" action="task_editEventTitle.php">
                    <div class="modal-header">
                        <h4 class="modal-title"><i class="mdi mdi-pencil"></i> Edit Event</h4>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" name="title" id="editTitle" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Location</label>
                            <input type="text" name="location" id="editLocation" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Color</label>
                            <select name="color" id="editColor" class="form-control">
                                <option value="#0071c5">● Dark blue</option>
                                <option value="#40E0D0">● Turquoise</option>
                                <option value="#008000">● Green</option>
                                <option value="#FFD700">● Yellow</option>
                                <option value="#FF8C00">● Orange</option>
                                <option value="#FF0000">● Red</option>
                                <option value="#000">● Black</option>
                            </select>
                        </div>
                        <div class="form-group" style="background:var(--danger-soft);border-radius:10px;padding:12px;">
                            <label style="color:var(--danger);margin:0;">
                                <input type="checkbox" name="delete" style="margin-right:8px;"> Delete this event
                            </label>
                        </div>
                        <input type="hidden" name="id" id="editId">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php include_once 'include/footer.php'; ?>

<script src="calendar/moment.min.js"></script>
<script src="calendar/fullcalendar.min.js"></script>
<script>
(function() {
    function init() {
        if (!window.jQuery || !window.jQuery.fn.fullCalendar) { return setTimeout(init, 100); }
        var $ = window.jQuery;

        $('#calendar').fullCalendar({
            themeSystem: 'bootstrap4',
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay,listMonth'
            },
            height: 'auto',
            editable: true,
            navLinks: true,
            weekNumbers: true,
            eventLimit: true,
            selectable: true,
            selectHelper: true,

            select: function(start, end) {
                $('#addStart').val(moment(start).format('YYYY-MM-DD HH:mm:ss'));
                $('#addEnd').val(moment(end).format('YYYY-MM-DD HH:mm:ss'));
                $('#ModalAdd').modal('show');
            },
            eventRender: function(event, element) {
                element.bind('dblclick', function() {
                    $('#editId').val(event.id);
                    $('#editTitle').val(event.title);
                    $('#editLocation').val(event.location || '');
                    $('#editColor').val(event.color);
                    $('#ModalEdit').modal('show');
                });
                if (event.location) {
                    element.attr('title', event.location);
                }
            },
            eventDrop: function(event) { saveDate(event); },
            eventResize: function(event) { saveDate(event); },
            events: [
                <?php foreach ($events as $event):
                    $start = $event['start'];
                    $end   = $event['end'];
                    if (strpos($start, '00:00:00') !== false) { $start = explode(' ', $start)[0]; }
                    if ($end && strpos($end, '00:00:00') !== false) { $end = explode(' ', $end)[0]; }
                ?>
                {
                    id: '<?= (int)$event['id']; ?>',
                    title: <?= json_encode($event['title']); ?>,
                    location: <?= json_encode($event['location']); ?>,
                    start: <?= json_encode($start); ?>,
                    end: <?= json_encode($end); ?>,
                    color: <?= json_encode($event['color']); ?>
                },
                <?php endforeach; ?>
            ]
        });

        function saveDate(event) {
            var start = event.start.format('YYYY-MM-DD HH:mm:ss');
            var end   = event.end ? event.end.format('YYYY-MM-DD HH:mm:ss') : start;
            $.ajax({
                url: 'task_editEventDate.php',
                type: 'POST',
                data: { Event: [event.id, start, end] },
                success: function(rep) {
                    if (rep.trim() !== 'OK') { alert('Could not save. Please try again.'); }
                },
                error: function() { alert('Network error while saving.'); }
            });
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

function openAddModal() {
    var now = new Date(), later = new Date(Date.now() + 60*60*1000);
    function fmt(d) {
        var p = n => String(n).padStart(2, '0');
        return d.getFullYear() + '-' + p(d.getMonth()+1) + '-' + p(d.getDate()) +
               ' ' + p(d.getHours()) + ':' + p(d.getMinutes()) + ':00';
    }
    jQuery('#addStart').val(fmt(now));
    jQuery('#addEnd').val(fmt(later));
    jQuery('#ModalAdd').modal('show');
}
</script>
</body>
</html>
