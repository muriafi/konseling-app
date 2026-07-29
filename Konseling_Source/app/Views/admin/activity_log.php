<section class="section-header">
    <div>
        <p class="eyebrow">Admin</p>
        <h1>Log Activity</h1>
    </div>
    <a class="button ghost" href="/admin/dashboard">Dashboard</a>
</section>

<section class="card">
    <h2>Aktivitas Terbaru</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Path</th>
                    <th>Payload</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= e($log['created_at']) ?></td>
                    <td>
                        <strong><?= e($log['user_name'] ?: 'Guest') ?></strong>
                        <small><?= e($log['username'] ?: '-') ?><?= $log['role'] ? ' · ' . e($log['role']) : '' ?></small>
                    </td>
                    <td><span class="badge"><?= e($log['action']) ?></span></td>
                    <td><?= e($log['path']) ?></td>
                    <td><code class="payload"><?= e($log['payload'] ?: '{}') ?></code></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$logs): ?>
                <tr><td colspan="5" class="empty">Belum ada aktivitas tercatat.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

