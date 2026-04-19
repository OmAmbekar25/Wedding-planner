        </main>
    </div><!-- /.app-main -->
</div><!-- /.app-shell -->

<script src="js/jquery.min.js"></script>
<script src="../js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.dataTables.min.js"></script>
<script src="js/dataTables.bootstrap4.min.js"></script>
<script src="js/dropzone.js"></script>
<script>
    $(document).ready(function() {
        if ($.fn.datepicker) { $('#wedding_date').datepicker(); }
        if ($.fn.DataTable) {
            if ($('#example').length)  { $('#example').DataTable();  }
            if ($('#features').length) { $('#features').DataTable(); }
        }
        $('[data-toggle="tooltip"]').tooltip();

        // Mobile sidebar toggle
        $('#sidebarToggle').on('click', function() {
            $('#appSidebar').toggleClass('open');
        });
    });

    $(document).on('click', '.view_data', function(){
        var id = $(this).attr("id");
        if (id) {
            $.ajax({
                url: "select.php",
                method: "POST",
                data: { id: id },
                success: function(data){
                    $('#package_detail').html(data);
                    $('#dataModal').modal('show');
                }
            });
        }
    });

    var _linksEl = document.getElementById('links');
    if (_linksEl) {
        _linksEl.onclick = function (event) {
            event = event || window.event;
            var target = event.target || event.srcElement,
                link = target.src ? target.parentNode : target,
                options = { index: link, event: event },
                links = this.getElementsByTagName('a');
            if (typeof blueimp !== 'undefined') { blueimp.Gallery(links, options); }
        };
    }

    // Count-up animation for stat values
    document.querySelectorAll('.stat-value[data-count]').forEach(function(el) {
        var target = parseInt(el.getAttribute('data-count'), 10) || 0;
        var dur = 900, start = performance.now();
        function step(now) {
            var t = Math.min(1, (now - start) / dur);
            var eased = 1 - Math.pow(1 - t, 3);
            el.textContent = Math.round(target * eased).toLocaleString();
            if (t < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    });
</script>

<div id="dataModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Details</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="package_detail"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

</body>
</html>
