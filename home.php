<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <title>فورم مع جدول</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <div class="form-container">
        <h2>تسجيل بيانات</h2>
        <form id="from-Data" method="POST">

            <input type="hidden" id="person_id" name="person_id">
            <div class="form-group">
                <label for="firstName">الاسم الأول</label>
                <input type="text" id="firstName" name="firstName" placeholder="ادخل الاسم الأول">
                <span class="error-message" id="firstName-error"></span>
            </div>

            <div class="form-group">
                <label for="lastName">الاسم الأخير</label>
                <input type="text" id="lastName" name="lastName" placeholder="ادخل الاسم الأخير">
                <span class="error-message" id="lastName-error"></span>
            </div>

            <div class="form-group">
                <label for="age">العمر</label>
                <input type="number" id="age" name="age" placeholder="ادخل عمرك">
                <span class="error-message" id="age-error"></span>
            </div>

            <button type="submit" id="submitBtn" class="submit-btn">إرسال</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>الاسم الأول</th>
                <th>الاسم الأخير</th>
                <th>العمر</th>
                <th>الحدث</th>
            </tr>
        </thead>
        <tbody id="from-body">
            <tr></tr>
        </tbody>
    </table>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel"> تحديث البيانات</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit_person_id" name="person_id">
                        <div class="mb-3">
                            <label>الاسم الأول</label>
                            <input type="text" id="edit_firstName" name="firstName" class="form-control">
                            <span class="error-message" id="edit_firstName_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>الاسم الأخير</label>
                            <input type="text" id="edit_lastName" name="lastName" class="form-control">
                            <span class="error-message" id="edit_lastName_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>العمر</label>
                            <input type="number" id="edit_age" name="age" class="form-control">
                            <span class="error-message" id="edit_age_error"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                        <button type="submit" class="btn btn-primary">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="jquery-3.7.1.min.js"></script>
    <script src="Ajax.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>


</html>