</div>
<!-- ============================================================== -->
<!-- End Container fluid  -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- footer -->
<!-- ============================================================== -->
<footer class="footer">
    © {{date('Y') }} Admin Login 
</footer>
<!-- ============================================================== -->
<!-- End footer -->
<!-- ============================================================== -->
</div>
<!-- ============================================================== -->
<!-- End Page wrapper  -->
<!-- ============================================================== -->
</div>
<!-- ============================================================== -->
<!-- End Wrapper -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- All Jquery -->
<!-- ============================================================== -->


<!-- <script src="{{ asset('asset/plugins/jquery/jquery.min.js') }}"></script> -->
<!-- Bootstrap tether Core JavaScript -->


<script>
    $(document).ready(function() {
        console.log("jQuery version:", $.fn.jquery);
        $('.datatables').DataTable({
            responsive: true,
            pageLength: 10, // show 10 by default
            ordering: true,
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ rows",
                paginate: {
                    next: "Next",
                    previous: "Previous"
                }
            }
        });
    });

    // SweetAlert Delete Confirmation
    $(document).ready(function() {
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                let form = this.closest('form');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>

<script src="{{ asset('asset/plugins/popper/popper.min.js') }}"></script>
<script src="{{ asset('asset/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
<!-- slimscrollbar scrollbar JavaScript -->
<script src="{{ asset('asset/js/jquery.slimscroll.js') }}"></script>
<!--Wave Effects -->
<script src="{{ asset('asset/js/waves.js') }}"></script>
<!--Menu sidebar -->
<script src="{{ asset('asset/js/sidebarmenu.js') }}"></script>
<!--stickey kit -->
<script src="{{ asset('asset/plugins/sticky-kit-master/dist/sticky-kit.min.js') }}"></script>
<script src="{{ asset('asset/plugins/sparkline/jquery.sparkline.min.js') }}"></script>
<!--Custom JavaScript -->
<script src="{{ asset('asset/js/custom.min.js') }}"></script>
<!-- ============================================================== -->
<!-- Style switcher -->
<!-- ============================================================== -->
<script src="{{ asset('asset/plugins/styleswitcher/jQuery.style.switcher.js') }}"></script>
<script src="{{ asset('asset/plugins/datatables.net/js/jquery.dataTables.min.js') }}"></script>

<script src="{{ asset('asset/plugins/sweetalert/sweetalert2@11.js') }}"></script>

</body>

</html>
