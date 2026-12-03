
<section class="page-heading">
    <div>
        <p class="eyebrow">ACADEMIC DEPARTMENTS</p>
        <h2>ข้อมูลสาขาวิชา</h2>
        <p class="page-description">รายการแผนกวิชาที่เปิดสอน</p>
    </div>
</section>

<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>ชื่อสาขาวิชา</th>
        </tr>
    </thead>

    <tbody>

        <?php if (!empty($majors)): ?>

            <?php foreach ($majors as $major): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars((string)($major['Major'] ?? '')) ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td>ยังไม่มีข้อมูลสาขาวิชา</td>
            </tr>

        <?php endif; ?>

    </tbody>
</table>
</div>
