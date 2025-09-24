<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- srcipt pendukung -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</head>
<style>
    .nav-link {
        text-decoration: none;
        /* hilangin underline */
        color: inherit;
    }
</style>

<body style="margin: 0; padding: 0; color: white;">
    <div style="display: flex;">
        <!-- sidebar -->
        <div style="width: 15%;">
            <?php $this->load->view('layout/sidebar'); ?>
        </div>
        <!-- main content -->
        <div style="width: 100%; background-color: #456882;">
            <!-- topbar -->
            <?php $this->load->view('layout/topbar'); ?>
            <div style="flex: 1; overflow-y: auto; padding: 5px 10px;">
                <?php echo $content; ?>
            </div>
        </div>
    </div>


</body>

</html>