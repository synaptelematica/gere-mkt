<?php $v->layout("theme/_tema", ["title" => "Page"]);
?>
<div class="blog">
  <div class="log-content">
    <div class="blog-product-title">
      <h2>Logs</h2>
    </div>

    <table class="table table-striped">
      <thead>
        <tr>
          <th scope="col">id</th>
          <th scope="col">type</th>
          <th scope="col">created</th>
          <th scope="col">description</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (!empty($logs)) :
          $counterLogs = 0;
          foreach ($logs as $log) :
            $counterLogs = $counterLogs + 1;
        ?>
            <tr>
              <th scope="row"><?= "{$log->id}"; ?></th>
              <td style="width:200px"><?= "{$log->type}"; ?></td>
              <td style="width:130px"><?= "{$log->created_at}"; ?></td>
              <td><?= "{$log->description}"; ?></td>
            </tr>
        <?php
          endforeach;
        endif;
        ?>
      </tbody>
    </table>

  </div>
</div>