<h1>Clients</h1>
<a href="<?php echo e(route('clients.create')); ?>">New client</a>

<?php if(session('success')): ?> <p><?php echo e(session('success')); ?></p> <?php endif; ?>
<?php if(session('error')): ?> <p style="color:red"><?php echo e(session('error')); ?></p> <?php endif; ?>

<table border="1" cellpadding="6">
  <thead>
    <tr>
      <th>Nombre</th>
      <th>CIF</th>
      <th>Organización</th>
      <th>Email</th>
      <th>Teléfono</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
  <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
      <td><a href="<?php echo e(route('clients.show', $client)); ?>"><?php echo e($client->nombre); ?></a></td>
      <td><?php echo e($client->cif); ?></td>
      <td><?php echo e($client->organizacion->nombre); ?></td>
      <td><?php echo e($client->email); ?></td>
      <td><?php echo e($client->telefono); ?></td>
      <td>
        <a href="<?php echo e(route('clients.edit', $client)); ?>">Editar</a>
        <form action="<?php echo e(route('clients.destroy', $client)); ?>" method="POST" style="display:inline">
          <?php echo csrf_field(); ?>
          <?php echo method_field('DELETE'); ?>
          <button type="submit" onclick="return confirm('¿Eliminar este cliente?')">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table><?php /**PATH /var/www/html/resources/views/clients/index.blade.php ENDPATH**/ ?>