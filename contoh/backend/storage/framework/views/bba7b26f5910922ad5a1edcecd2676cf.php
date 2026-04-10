

<?php $__env->startSection('title', 'Chat Pasien'); ?>
<?php $__env->startSection('subtitle', 'Balas pesan dari pasien'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card" style="padding: 0; overflow: hidden;">
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('chat-panel');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2261558062-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\BSI\Downloads\269022\269088\backend\resources\views/admin/chat.blade.php ENDPATH**/ ?>