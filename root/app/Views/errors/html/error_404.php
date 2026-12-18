<?php
/**
 * The 404 page, in the public layout. The exception message is only shown outside production.
 *
 * @var string|null $message
 */
helper(['html', 'list']);
$request = service('request');
echo view('public_notFound', [
    'locale'  => method_exists($request, 'getLocale') ? $request->getLocale() : config('App')->defaultLocale,
    'slug'    => 'not-found',
    'message' => ENVIRONMENT !== 'production' ? ($message ?? '') : '',
]);
