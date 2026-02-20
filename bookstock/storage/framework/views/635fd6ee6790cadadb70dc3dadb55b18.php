<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Books List</h2>
    <a href="<?php echo e(route('books.create')); ?>" class="btn btn-primary">Add New Book</a>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger">
        <?php echo e(session('error')); ?>

    </div>
<?php endif; ?>

<?php if($books->count() > 0): ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>ISBN</th>
                    <th>Category</th>
                    <th>Author</th>
                    <th>Published</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <?php if($book->cover_image): ?>
                                <img src="<?php echo e(asset('storage/' . $book->cover_image)); ?>" 
                                     alt="<?php echo e($book->title); ?>" 
                                     class="img-thumbnail" 
                                     style="width: 60px; height: 80px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-secondary d-inline-block text-white text-center" 
                                     style="width: 60px; height: 80px; line-height: 80px; font-size: 12px;">
                                    No Cover
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?php echo e($book->title); ?></strong>
                            <br>
                            <small class="text-muted"><?php echo e(Str::limit($book->description, 50)); ?></small>
                        </td>
                        <td><?php echo e($book->isbn); ?></td>
                        <td>
                            <span class="badge bg-info"><?php echo e($book->category_name); ?></span>
                        </td>
                        <td><?php echo e($book->author_name); ?></td>
                        <td><?php echo e(date('M d, Y', strtotime($book->published_at))); ?></td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="<?php echo e(route('books.show', $book->id)); ?>" 
                                   class="btn btn-sm btn-outline-primary" 
                                   title="View">
                                    <i class="bi bi-eye"></i> View
                                </a>
                                <a href="<?php echo e(route('books.edit', $book->id)); ?>" 
                                   class="btn btn-sm btn-outline-warning" 
                                   title="Edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="<?php echo e(route('books.destroy', $book->id)); ?>" 
                                      method="POST" 
                                      style="display: inline-block;"
                                      onsubmit="return confirm('Are you sure you want to delete this book?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" 
                                            class="btn btn-sm btn-outline-danger" 
                                            title="Delete">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="text-center py-5">
        <h4 class="text-muted">No books found</h4>
        <p class="text-muted">Start by adding your first book to the library.</p>
        <a href="<?php echo e(route('books.create')); ?>" class="btn btn-primary">Add New Book</a>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\bookstock\resources\views/books/index.blade.php ENDPATH**/ ?>