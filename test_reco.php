<?php
$user = \App\Models\User::first();
auth()->login($user);
$req = request()->merge(['limit' => 5, 'city' => 'Purwokerto', 'budget' => '$$', 'suasana' => 'Aesthetic']);
$resp = app(\App\Http\Controllers\Api\CafeApiController::class)->recommendations($req);
echo $resp->getContent();
