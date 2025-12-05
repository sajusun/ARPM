<?php if (isset($component)) { $__componentOriginal91fdd17964e43374ae18c674f95cdaa3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3 = $attributes; } ?>
<?php $component = App\View\Components\AdminLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="container py-4">
        <div class="max-w-5xl mx-auto p-6 bg-white shadow rounded">
            <h1 class="text-2xl font-bold mb-6">Manage Role Permissions</h1>

            <?php if(session('role')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded mb-4">
                    <?php echo e(session('role')); ?>

                </div>
            <?php endif; ?>

            <div class="overflow-x-auto">
                <form action="<?php echo e(route('admin.roles.update')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <table class="table-auto w-full border capitalize text-gray-600">
                        <thead>
                        <tr class="bg-gray-100 text-center capitalize">
                            <th class="p-1 border">Permission</th>
                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <th><?php echo e($role->name); ?></th>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="text-center border p-2">
                                <td class="p-1 font-semibold border"><?php echo e($permission->name); ?></td>
                                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <td class="text-center border">
                                        <input type="checkbox" class="cursor-pointer"
                                               name="permissions[<?php echo e($role->id); ?>][]"
                                               value="<?php echo e($permission->id); ?>"
                                            <?php echo e($role->permissions->contains($permission->id) ? 'checked' : ''); ?>>
                                    </td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                    <?php if (\Illuminate\Support\Facades\Blade::check('hasPermission', '*')): ?>
                    <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Save Permissions
                    </button>
                    <?php endif; ?>

                </form>

            </div>
        </div>

        
        <div class="max-w-5xl mx-auto p-6 bg-white shadow rounded">

            <h1 class="text-2xl font-bold mb-4">Admin Users Management</h1>

            <!-- Success Message -->
            <?php if(session('admin')): ?>
                <div class="bg-green-100 text-green-700 p-2 mb-4 rounded">
                    <?php echo e(session('admin')); ?>

                </div>
            <?php endif; ?>

            <!-- Admin Users Table -->
            <div class="overflow-x-auto">
                <table class="w-full border border-gray-300 rounded-lg">
                    <thead>
                    <tr class="bg-gray-100 text-center">
                        <th class="p-3 border">#</th>
                        <th class="p-3 border">Name</th>
                        <th class="p-3 border">Email</th>
                        <th class="p-3 border">Role</th>
                        <th class="p-3 border">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__currentLoopData = $adminUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="p-3 border"><?php echo e($index + 1); ?></td>
                            <td class="p-3 border"><?php echo e($user->name); ?></td>
                            <td class="p-3 border"><?php echo e($user->email); ?></td>
                            <td class="p-3 border">
                                <form action="<?php echo e(route('admin.users.changeRole', $user->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <select name="role_id" onchange="this.form.submit()"
                                            class="border-0 cursor-pointer p-1 w-full">
                                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option
                                                value="<?php echo e($role->id); ?>" <?php echo e($user->role_id == $role->id ? 'selected' : ''); ?>>
                                                <?php echo e($role->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </form>
                            </td>
                            <td class="p-3 border space-x-2 text-center">
                                <a href="<?php echo e(route('admin.users.edit', $user->id)); ?>"
                                   class="text-blue-600 hover:underline">Edit</a>
                                <form action="<?php echo e(route('admin.users.delete', $user->id)); ?>" method="POST"
                                      class="inline-block" onsubmit="return confirm('Delete this user?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <?php if (\Illuminate\Support\Facades\Blade::check('hasPermission', '*')): ?>
            <!-- Create New Admin Button -->
            <div class="mt-6">
                <a href="<?php echo e(route('admin.users.create')); ?>"
                   class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Add New Admin</a>
            </div>
            <?php endif; ?>



        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $attributes = $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $component = $__componentOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php /**PATH C:\Users\Dell\Herd\ARPM\resources\views\admin\roles\index.blade.php ENDPATH**/ ?>