<?php defined('ALTUMCODE') || die() ?>

<div data-biolink-block-id="<?= $data->link->biolink_block_id ?>" class="col-12 my-2">
    <?= (is_string($data->link->settings) ? json_decode($data->link->settings) : $data->link->settings)->html ?>
</div>
