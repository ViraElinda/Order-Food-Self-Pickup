<div class="max-w-4xl mx-auto p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Review Menu</h2>

    <?php if(empty($reviews)): ?>
        <p class="text-gray-500">Belum ada review untuk menu ini.</p>
    <?php else: ?>
        <ul class="space-y-4">
            <?php foreach($reviews as $r): ?>
                <li class="border p-4 rounded">
                    <div class="flex justify-between items-center mb-1">
                        <span class="font-semibold"><?= $r['rating'] ?> / 5 Bintang</span>
                        <span class="text-sm text-gray-500"><?= date('d-m-Y H:i', strtotime($r['created_at'])) ?></span>
                    </div>
                    <div><?= esc($r['komentar']) ?></div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
