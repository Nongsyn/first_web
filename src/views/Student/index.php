<section class="page-heading">
    <div>
        <p class="eyebrow">STUDENT DIRECTORY</p>
        <h2>ข้อมูลนักเรียน</h2>
        <p class="page-description">รายชื่อและข้อมูลติดต่อของนักเรียนทั้งหมด</p>
    </div>
    <div class="heading-actions">
        <a class="button button-primary" href="Index.php?page=student&amp;action=create">+ เพิ่มนักศึกษา</a>
        <div class="record-count">
            <span class="count-dot" aria-hidden="true"></span>
            <?= count($students ?? []) ?> คน
        </div>
    </div>
</section>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th scope="col">รหัสนักศึกษา</th>
                <th scope="col">ชื่อ-นามสกุล</th>
                <th scope="col">สาขาวิชา</th>
                <th scope="col">เบอร์โทรศัพท์</th>
                <th scope="col">จัดการ</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($students)): ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars((string)($student['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td><?= htmlspecialchars((string)($student['stdname'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($student['major'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($student['tel'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <form class="inline-form" action="Index.php?page=student&amp;action=delete" method="post"
                                onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนักเรียนนี้?')">
                                <input type="hidden" name="id" value="<?= htmlspecialchars((string)($student['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                <button class="button button-danger button-small" type="submit">ลบ</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="empty-row">
                    <td colspan="5">ยังไม่มีข้อมูลนักเรียน</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>