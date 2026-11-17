<?php

test('la racine redirige vers les demandes', function () {
    $this->get('/')->assertRedirect('/evenements');
});