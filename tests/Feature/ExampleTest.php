<?php

test('the application redirects visitors to the buyer dashboard', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('buyer.dashboard'));
});
