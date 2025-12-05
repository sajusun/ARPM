
<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="max-w-7xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">Project Details</h2>

            <div class="bg-white p-4 rounded shadow mb-4">
                <h3 class="text-lg font-bold"><?php echo e($project->name); ?> <span class="text-sm text-gray-500">v<?php echo e($project->version); ?></span></h3>
                <p class="mt-2 text-gray-600"><?php echo e($project->title); ?></p>
                <p class="mt-2 text-gray-600"><?php echo e($project->description); ?></p>
                <p class="text-sm mt-2 text-gray-500">Tags: <?php echo e($project->tags); ?></p>
                <p class="text-sm text-gray-500">Author: <?php echo e($project->author); ?></p>
                <a href="<?php echo e($project->url); ?>" class="text-indigo-600 text-sm hover:underline">Visit Website</a>
            </div>

    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH C:\Users\Dell\Herd\ARPM\resources\views\admin\welcome.blade.php ENDPATH**/ ?>