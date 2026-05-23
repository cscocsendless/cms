<?php $stats = $data['stats'] ?? []; ?>

<?php Theme::render('layout/header'); ?>

<?php Theme::render('layout/hero'); ?>

<?php Theme::render('layout/features'); ?>

<?php Theme::render('layout/stats', ['stats' => $stats]); ?>

<?php Theme::render('layout/footer'); ?>