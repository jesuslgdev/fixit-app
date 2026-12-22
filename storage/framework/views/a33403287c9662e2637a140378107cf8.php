<h1>Create client</h1>

<?php if($errors->any()): ?>
  <ul>
    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <li><?php echo e($error); ?></li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </ul>
<?php endif; ?>

<form action="<?php echo e(route('clients.store')); ?>" method="POST">
  <?php echo csrf_field(); ?>
  <label>Organización:</label>
  <select name="organizacion_id" required>
    <option value="">— Selecciona —</option>
    <?php $__currentLoopData = $organizaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $organizacion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <option value="<?php echo e($organizacion->id); ?>" <?php if(old('organizacion_id') == $organizacion->id): echo 'selected'; endif; ?>>
        <?php echo e($organizacion->nombre); ?>

      </option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </select><br>

  <label>Nombre:</label> <input type="text" name="nombre" value="<?php echo e(old('nombre')); ?>" required><br>
  <label>CIF:</label> <input type="text" name="cif" value="<?php echo e(old('cif')); ?>" required><br>
  <label>Email:</label> <input type="email" name="email" value="<?php echo e(old('email')); ?>" required><br>
  <label>Teléfono:</label> <input type="text" name="telefono" value="<?php echo e(old('telefono')); ?>" required><br>
  <label>Dirección:</label> <input type="text" name="direccion" value="<?php echo e(old('direccion')); ?>" required><br>
  <label>Persona de contacto:</label> <input type="text" name="persona_contacto" value="<?php echo e(old('persona_contacto')); ?>"><br>
  <label>Notas:</label> <textarea name="notas"><?php echo e(old('notas')); ?></textarea><br>

  <button type="submit">Guardar</button>
  <a href="<?php echo e(route('clients.index')); ?>">Cancelar</a>
</form><?php /**PATH /var/www/html/resources/views/clients/create.blade.php ENDPATH**/ ?>