<section class="student-form-panel" aria-labelledby="create-student-title">
    <header class="form-heading">
        <p class="eyebrow">STUDENT RECORD</p>
        <h2 id="create-student-title">เพิ่มข้อมูลนักศึกษา</h2>
        <p>กรอกข้อมูลนักศึกษาให้ครบถ้วน</p>
    </header>

    <form class="student-form" action="Index.php?page=student&amp;action=store" method="post">
        <div class="form-field">
            <label for="id">รหัสนักศึกษา</label>
            <input type="text" id="id" name="id" placeholder="กรอกรหัสนักศึกษา" required>
        </div>

        <div class="form-field">
            <label for="stdname">ชื่อนักศึกษา</label>
            <input type="text" id="stdname" name="stdname" placeholder="กรอกชื่อ-นามสกุล" autocomplete="name" required>
        </div>

        <div class="form-field">
            <label for="major">แผนกวิชา</label>
            <input type="text" id="major" name="major" placeholder="กรอกแผนกวิชา" required>
        </div>

        <div class="form-field">
            <label for="tel">เบอร์โทรศัพท์</label>
            <input type="tel" id="tel" name="tel" placeholder="กรอกเบอร์โทรศัพท์" autocomplete="tel" inputmode="tel" required>
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">บันทึกข้อมูล</button>
            <a class="button" href="Index.php?page=student">ยกเลิก</a>
        </div>
    </form>
</section>
