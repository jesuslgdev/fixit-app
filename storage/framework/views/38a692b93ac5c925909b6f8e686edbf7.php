<h1><?php echo e($client->nombre); ?></h1>
<p><strong>Organización:</strong>
  <a href="<?php echo e(route('organizaciones.show', $client->organizacion)); ?>"><?php echo e($client->organizacion->nombre); ?></a></p>
<p><strong>CIF:</strong> <?php echo e($client->cif); ?></p>
<p><strong>Email:</strong> <?php echo e($client->email); ?></p>
<p><strong>Teléfono:</strong> <?php echo e($client->telefono); ?></p>
<p><strong>Dirección:</strong> <?php echo e($client->direccion); ?></p>
<p><strong>Persona de contacto:</strong> <?php echo e($client->persona_contacto ?? '—'); ?></p>
<p><strong>Notas:</strong> <?php echo e($client->notas ?? '—'); ?></p>
<a href="<?php echo e(route('clients.edit', $client)); ?>">Editar</a>
<a href="<?php echo e(route('clients.index')); ?>">Volver</a><?php /**PATH /var/www/html/resources/views/clients/show.blade.php ENDPATH**/ ?>