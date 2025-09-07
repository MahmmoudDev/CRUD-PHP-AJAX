$(document).ready(function () {

    let currentPage = 1;
    const rowsPerPage = 5;

    function updateTablePagination() {
        let rows = $("#from-body tr");
        let totalPages = Math.ceil(rows.length / rowsPerPage);
        rows.hide();
        let start = (currentPage - 1) * rowsPerPage;
        let end = start + rowsPerPage;
        rows.slice(start, end).show();

        $("#pagination").remove();

        if (totalPages > 1) {
            let pagination = `
<div id="pagination" style="margin-top:10px; text-align:center;">
    <button id="prevBtn" class="btn btn-light btn-sm" ${currentPage === 1 ? 'disabled' : ''}>
        &#8592; السابق
    </button>
    <span style="margin:0 10px;">${currentPage} / ${totalPages}</span>
    <button id="nextBtn" class="btn btn-light btn-sm" ${currentPage === totalPages ? 'disabled' : ''}>
        التالي &#8594;
    </button>
</div>
`;

            $("#from-body").after(pagination);

            $("#prevBtn").click(function () {
                if (currentPage > 1) {
                    currentPage--;
                    updateTablePagination();
                }
            });

            $("#nextBtn").click(function () {
                if (currentPage < totalPages) {
                    currentPage++;
                    updateTablePagination();
                }
            });

        }
    }

    
    function showData() {
        $.ajax({
            url: "showData.php",
            type: "GET",
            success: function (data) {
                $("#from-body").html(data);
                currentPage = 1;
                updateTablePagination();
            }
        });
    }

    $("#from-Data").on("submit", function (e) {
        e.preventDefault();
        let Fname = $("#firstName").val();
        let Lname = $("#lastName").val();
        let age = $("#age").val();

        $('.error-message').text('');
        let errors = [];
        if (!Fname) { $('#firstName-error').text("الاسم الأول مطلوب *"); errors.push('firstName'); }
        if (!Lname) { $('#lastName-error').text("الاسم الأخير مطلوب *"); errors.push('lastName'); }
        if (!age) { $('#age-error').text("العمر مطلوب *"); errors.push('age'); }
        if (errors.length > 0) return;

        $.ajax({
            url: "InsertData.php",
            type: "POST",
            data: { firstName: Fname, lastName: Lname, age: age },
            success: function (response) {
                showData();
                $("#from-Data")[0].reset();
                Swal.fire({
                    icon: 'success',
                    title: 'تمت الإضافة!',
                    text: 'تمت إضافة البيانات بنجاح',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        });
    });

    $("#editForm").on("submit", function (e) {
        e.preventDefault();
        let Fname = $("#edit_firstName").val();
        let Lname = $("#edit_lastName").val();
        let age = $("#edit_age").val();
        let id = $("#edit_person_id").val();

        $('.error-message').text('');
        let errors = [];
        if (!Fname) { $('#edit_firstName_error').text("الاسم الأول مطلوب *"); errors.push('firstName'); }
        if (!Lname) { $('#edit_lastName_error').text("الاسم الأخير مطلوب *"); errors.push('lastName'); }
        if (!age) { $('#edit_age_error').text("العمر مطلوب *"); errors.push('age'); }
        if (errors.length > 0) return;

        $.ajax({
            url: 'updateData.php',
            type: 'POST',
            data: { person_id: id, firstName: Fname, lastName: Lname, age: age },
            success: function (response) {
                showData();
                var editModalEl = document.getElementById('editModal');
                var modal = bootstrap.Modal.getInstance(editModalEl);
                modal.hide();
            }
        });
    });

    $(document).on('click', '.btn-delete', function () {
        let btn = $(this);
        let id = btn.data('id');

        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: "لن تتمكن من التراجع عن هذا!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'نعم، احذف!',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "DeleteData.php",
                    type: "POST",
                    data: { person_id: id },
                    success: function () {
                        showData();
                        Swal.fire(
                            'تم الحذف!',
                            'تم حذف البيانات بنجاح.',
                            'success'
                        );
                    }
                });
            }
        });
    });

    $(document).on('click', '.btn-Edite', function () {
        let id = $(this).data('id');

        $.ajax({
            url: "EditeData.php",
            type: "POST",
            data: { person_id: id },
            dataType: "json",
            success: function (data) {
                $("#edit_person_id").val(data.id);
                $("#edit_firstName").val(data.firstName);
                $("#edit_lastName").val(data.lastName);
                $("#edit_age").val(data.age);

                var editModal = new bootstrap.Modal(document.getElementById('editModal'));
                editModal.show();
            }
        });
    });

    showData();
});
