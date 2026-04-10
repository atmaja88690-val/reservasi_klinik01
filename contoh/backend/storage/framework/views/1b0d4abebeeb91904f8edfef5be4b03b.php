<div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('message')): ?>
        <div class="alert alert-success"><?php echo e(session('message')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="form-row" style="margin-bottom:16px;">
        <div class="form-group">
            <label>Status</label>
            <select wire:model.live="filterStatus" class="form-control">
                <option value="">Semua Status</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="cancelled">Cancelled</option>
                <option value="completed">Completed</option>
            </select>
        </div>
        <div class="form-group">
            <label>Dokter</label>
            <select wire:model.live="filterDoctorId" class="form-control">
                <option value="">Semua Dokter</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($doctor->id); ?>"><?php echo e($doctor->name); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Dari Tanggal</label>
            <input type="date" wire:model.live="filterDateFrom" class="form-control">
        </div>
        <div class="form-group">
            <label>Sampai Tanggal</label>
            <input type="date" wire:model.live="filterDateTo" class="form-control">
        </div>
    </div>

    
    <table class="tbl">
        <thead>
            <tr>
                <th>#</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <tr>
                    <td style="color:#94a3b8; font-size:12px;"><?php echo e($appointment->id); ?></td>
                    <td style="font-weight:500;"><?php echo e($appointment->patient->name ?? '-'); ?></td>
                    <td><?php echo e($appointment->slot->doctor->name ?? '-'); ?></td>
                    <td><?php echo e($appointment->slot->date?->format('d/m/Y') ?? '-'); ?></td>
                    <td style="font-size:13px; color:#475569;">
                        <?php echo e($appointment->slot->start_time ?? ''); ?> – <?php echo e($appointment->slot->end_time ?? ''); ?>

                    </td>
                    <td>
                        <span class="badge badge-<?php echo e($appointment->status); ?>">
                            <?php echo e(ucfirst($appointment->status)); ?>

                        </span>
                    </td>
                    <td>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($appointment->status === 'pending'): ?>
                            <button wire:click="updateStatus(<?php echo e($appointment->id); ?>, 'confirmed')"
                                class="btn btn-success btn-sm">Konfirmasi</button>
                            <button wire:click="updateStatus(<?php echo e($appointment->id); ?>, 'cancelled')"
                                wire:confirm="Batalkan appointment ini?"
                                class="btn btn-danger btn-sm">Batalkan</button>
                        <?php elseif($appointment->status === 'confirmed'): ?>
                            <button wire:click="updateStatus(<?php echo e($appointment->id); ?>, 'completed')"
                                class="btn btn-info btn-sm">Selesai</button>
                            <button wire:click="updateStatus(<?php echo e($appointment->id); ?>, 'cancelled')"
                                wire:confirm="Batalkan appointment ini?"
                                class="btn btn-danger btn-sm">Batalkan</button>
                        <?php else: ?>
                            <span style="color:#94a3b8; font-size:12px;">—</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <tr>
                    <td colspan="7" style="text-align:center; color:#94a3b8; padding:28px;">
                        Tidak ada appointment ditemukan.
                    </td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>

    <div class="pagination">
        <?php echo e($appointments->links()); ?>

    </div>
</div>
<?php /**PATH C:\Users\BSI\Downloads\269022\269088\backend\resources\views/livewire/appointment-list.blade.php ENDPATH**/ ?>