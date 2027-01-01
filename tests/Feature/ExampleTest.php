<?php

test('the application redirects the home page to login', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});
