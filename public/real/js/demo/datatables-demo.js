// Call the dataTables jQuery plugin
$(document).ready(function () {
  $('#dataTable').DataTable({
    "pageLength": 6,
    "lengthMenu": [[6, 10, 25, 50, -1], [6, 10, 25, 50, "All"]]
  });
});
