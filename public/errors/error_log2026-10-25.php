<?php http_response_code(404); exit('404'); ?>
LOGS:

[Exception] 25.10.2026 21:16:34
⚠️Notice: Non-canonical cast (double) is deprecated, use the (float) cast instead

#0 D:/Agro/Agronom/vendor/digitalstars/simplevk/src/Bot.php:446
446: $result_parse[] = (double)$number_temp;

#1 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#2 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#3 D:/Agro/Agronom/vendor/composer/ClassLoader.php:427
427: $includeFile($file);

➡ #4 D:/Agro/Agronom/app/VkBot/VkBot.php:32
32: $bot = Bot::create($vk);

#5 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/ControllerDispatcher.php:46
46: return $controller->{$method}(...array_values($parameters));

#6 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:276
276: return $this->controllerDispatcher()->dispatch(

#7 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:216
216: return $this->runController();

#8 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
834: $request, $route->run()

#9 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#10 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php:52
52: return $next($request);

#11 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#12 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php:104
104: return tap($next($request), function ($response) use ($request) {

#13 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#14 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/View/Middleware/ShareErrorsFromSession.php:48
48: return $next($request);

#15 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#16 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:120
120: $response = $next($request);

#17 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:63
63: return $this->handleStatefulRequest($request, $session, $next);

#18 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#19 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/AddQueuedCookiesToResponse.php:36
36: $response = $next($request);

#20 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#21 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/EncryptCookies.php:74
74: return $this->encrypt($next($this->decrypt($request)));

#22 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#23 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#24 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:833
833: ->then(fn ($request) => $this->prepareResponse(

#25 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:812
812: $this->runRouteWithinStack($route, $request)

#26 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:776
776: return $this->runRoute($request, $this->findRoute($request));

#27 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:765
765: return $this->dispatchToRoute($request);

#28 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:200
200: return $this->router->dispatch($request);

#29 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#30 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#31 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php:31
31: return parent::handle($request, $next);

#32 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#33 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#34 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:51
51: return parent::handle($request, $next);

#35 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#36 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php:27
27: return $next($request);

#37 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#38 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php:110
110: return $next($request);

#39 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#40 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php:61
61: return $next($request);

#41 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#42 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php:58
58: return $next($request);

#43 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#44 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php:22
22: return $next($request);

#45 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#46 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php:28
28: return $next($request);

#47 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#48 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#49 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:175
175: ->then($this->dispatchToRouter());

#50 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:144
144: $response = $this->sendRequestThroughRouter($request);

#51 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #52 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#53 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:40
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:45
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:46
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:47
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:48
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:49
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:50
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:51
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:52
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:53
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:54
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:56
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:57
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:58
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:59
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:16:59
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:17:00
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:23:50
⚠️Notice: Non-canonical cast (double) is deprecated, use the (float) cast instead

#0 D:/Agro/Agronom/vendor/digitalstars/simplevk/src/Bot.php:446
446: $result_parse[] = (double)$number_temp;

#1 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#2 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#3 D:/Agro/Agronom/vendor/composer/ClassLoader.php:427
427: $includeFile($file);

➡ #4 D:/Agro/Agronom/app/VkBot/VkBot.php:32
32: $bot = Bot::create($vk);

#5 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/ControllerDispatcher.php:46
46: return $controller->{$method}(...array_values($parameters));

#6 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:276
276: return $this->controllerDispatcher()->dispatch(

#7 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:216
216: return $this->runController();

#8 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
834: $request, $route->run()

#9 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#10 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php:52
52: return $next($request);

#11 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#12 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php:104
104: return tap($next($request), function ($response) use ($request) {

#13 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#14 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/View/Middleware/ShareErrorsFromSession.php:48
48: return $next($request);

#15 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#16 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:120
120: $response = $next($request);

#17 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:63
63: return $this->handleStatefulRequest($request, $session, $next);

#18 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#19 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/AddQueuedCookiesToResponse.php:36
36: $response = $next($request);

#20 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#21 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/EncryptCookies.php:74
74: return $this->encrypt($next($this->decrypt($request)));

#22 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#23 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#24 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:833
833: ->then(fn ($request) => $this->prepareResponse(

#25 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:812
812: $this->runRouteWithinStack($route, $request)

#26 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:776
776: return $this->runRoute($request, $this->findRoute($request));

#27 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:765
765: return $this->dispatchToRoute($request);

#28 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:200
200: return $this->router->dispatch($request);

#29 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#30 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#31 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php:31
31: return parent::handle($request, $next);

#32 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#33 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#34 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:51
51: return parent::handle($request, $next);

#35 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#36 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php:27
27: return $next($request);

#37 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#38 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php:110
110: return $next($request);

#39 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#40 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php:61
61: return $next($request);

#41 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#42 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php:58
58: return $next($request);

#43 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#44 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php:22
22: return $next($request);

#45 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#46 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php:28
28: return $next($request);

#47 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#48 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#49 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:175
175: ->then($this->dispatchToRouter());

#50 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:144
144: $response = $this->sendRequestThroughRouter($request);

#51 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #52 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#53 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:23:55
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:23:58
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:24:02
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:26:49
⚠️Notice: Non-canonical cast (double) is deprecated, use the (float) cast instead

#0 D:/Agro/Agronom/vendor/digitalstars/simplevk/src/Bot.php:446
446: $result_parse[] = (double)$number_temp;

#1 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#2 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#3 D:/Agro/Agronom/vendor/composer/ClassLoader.php:427
427: $includeFile($file);

➡ #4 D:/Agro/Agronom/app/VkBot/VkBot.php:37
37: $bot = Bot::create($vk);

#5 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/ControllerDispatcher.php:46
46: return $controller->{$method}(...array_values($parameters));

#6 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:276
276: return $this->controllerDispatcher()->dispatch(

#7 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:216
216: return $this->runController();

#8 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
834: $request, $route->run()

#9 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#10 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php:52
52: return $next($request);

#11 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#12 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php:104
104: return tap($next($request), function ($response) use ($request) {

#13 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#14 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/View/Middleware/ShareErrorsFromSession.php:48
48: return $next($request);

#15 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#16 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:120
120: $response = $next($request);

#17 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:63
63: return $this->handleStatefulRequest($request, $session, $next);

#18 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#19 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/AddQueuedCookiesToResponse.php:36
36: $response = $next($request);

#20 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#21 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/EncryptCookies.php:74
74: return $this->encrypt($next($this->decrypt($request)));

#22 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#23 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#24 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:833
833: ->then(fn ($request) => $this->prepareResponse(

#25 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:812
812: $this->runRouteWithinStack($route, $request)

#26 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:776
776: return $this->runRoute($request, $this->findRoute($request));

#27 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:765
765: return $this->dispatchToRoute($request);

#28 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:200
200: return $this->router->dispatch($request);

#29 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#30 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#31 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php:31
31: return parent::handle($request, $next);

#32 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#33 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#34 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:51
51: return parent::handle($request, $next);

#35 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#36 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php:27
27: return $next($request);

#37 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#38 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php:110
110: return $next($request);

#39 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#40 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php:61
61: return $next($request);

#41 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#42 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php:58
58: return $next($request);

#43 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#44 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php:22
22: return $next($request);

#45 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#46 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php:28
28: return $next($request);

#47 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#48 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#49 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:175
175: ->then($this->dispatchToRouter());

#50 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:144
144: $response = $this->sendRequestThroughRouter($request);

#51 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #52 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#53 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:26:52
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:27:02
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:27:53
⚠️Notice: Non-canonical cast (double) is deprecated, use the (float) cast instead

#0 D:/Agro/Agronom/vendor/digitalstars/simplevk/src/Bot.php:446
446: $result_parse[] = (double)$number_temp;

#1 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#2 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#3 D:/Agro/Agronom/vendor/composer/ClassLoader.php:427
427: $includeFile($file);

➡ #4 D:/Agro/Agronom/app/VkBot/VkBot.php:37
37: $bot = Bot::create($vk);

#5 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/ControllerDispatcher.php:46
46: return $controller->{$method}(...array_values($parameters));

#6 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:276
276: return $this->controllerDispatcher()->dispatch(

#7 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:216
216: return $this->runController();

#8 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
834: $request, $route->run()

#9 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#10 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php:52
52: return $next($request);

#11 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#12 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php:104
104: return tap($next($request), function ($response) use ($request) {

#13 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#14 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/View/Middleware/ShareErrorsFromSession.php:48
48: return $next($request);

#15 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#16 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:120
120: $response = $next($request);

#17 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:63
63: return $this->handleStatefulRequest($request, $session, $next);

#18 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#19 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/AddQueuedCookiesToResponse.php:36
36: $response = $next($request);

#20 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#21 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/EncryptCookies.php:74
74: return $this->encrypt($next($this->decrypt($request)));

#22 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#23 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#24 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:833
833: ->then(fn ($request) => $this->prepareResponse(

#25 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:812
812: $this->runRouteWithinStack($route, $request)

#26 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:776
776: return $this->runRoute($request, $this->findRoute($request));

#27 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:765
765: return $this->dispatchToRoute($request);

#28 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:200
200: return $this->router->dispatch($request);

#29 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#30 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#31 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php:31
31: return parent::handle($request, $next);

#32 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#33 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#34 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:51
51: return parent::handle($request, $next);

#35 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#36 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php:27
27: return $next($request);

#37 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#38 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php:110
110: return $next($request);

#39 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#40 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php:61
61: return $next($request);

#41 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#42 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php:58
58: return $next($request);

#43 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#44 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php:22
22: return $next($request);

#45 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#46 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php:28
28: return $next($request);

#47 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#48 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#49 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:175
175: ->then($this->dispatchToRouter());

#50 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:144
144: $response = $this->sendRequestThroughRouter($request);

#51 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #52 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#53 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:27:57
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:39:23
⚠️Notice: Non-canonical cast (double) is deprecated, use the (float) cast instead

#0 D:/Agro/Agronom/vendor/digitalstars/simplevk/src/Bot.php:446
446: $result_parse[] = (double)$number_temp;

#1 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#2 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#3 D:/Agro/Agronom/vendor/composer/ClassLoader.php:427
427: $includeFile($file);

➡ #4 D:/Agro/Agronom/app/VkBot/VkBot.php:37
37: $bot = Bot::create($vk);

#5 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/ControllerDispatcher.php:46
46: return $controller->{$method}(...array_values($parameters));

#6 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:276
276: return $this->controllerDispatcher()->dispatch(

#7 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:216
216: return $this->runController();

#8 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
834: $request, $route->run()

#9 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#10 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php:52
52: return $next($request);

#11 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#12 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php:104
104: return tap($next($request), function ($response) use ($request) {

#13 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#14 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/View/Middleware/ShareErrorsFromSession.php:48
48: return $next($request);

#15 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#16 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:120
120: $response = $next($request);

#17 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:63
63: return $this->handleStatefulRequest($request, $session, $next);

#18 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#19 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/AddQueuedCookiesToResponse.php:36
36: $response = $next($request);

#20 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#21 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/EncryptCookies.php:74
74: return $this->encrypt($next($this->decrypt($request)));

#22 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#23 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#24 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:833
833: ->then(fn ($request) => $this->prepareResponse(

#25 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:812
812: $this->runRouteWithinStack($route, $request)

#26 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:776
776: return $this->runRoute($request, $this->findRoute($request));

#27 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:765
765: return $this->dispatchToRoute($request);

#28 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:200
200: return $this->router->dispatch($request);

#29 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#30 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#31 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php:31
31: return parent::handle($request, $next);

#32 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#33 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#34 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:51
51: return parent::handle($request, $next);

#35 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#36 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php:27
27: return $next($request);

#37 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#38 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php:110
110: return $next($request);

#39 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#40 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php:61
61: return $next($request);

#41 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#42 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php:58
58: return $next($request);

#43 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#44 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php:22
22: return $next($request);

#45 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#46 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php:28
28: return $next($request);

#47 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#48 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#49 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:175
175: ->then($this->dispatchToRouter());

#50 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:144
144: $response = $this->sendRequestThroughRouter($request);

#51 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #52 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#53 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:39:27
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:40:32
⚠️Notice: Non-canonical cast (double) is deprecated, use the (float) cast instead

#0 D:/Agro/Agronom/vendor/digitalstars/simplevk/src/Bot.php:446
446: $result_parse[] = (double)$number_temp;

#1 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#2 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#3 D:/Agro/Agronom/vendor/composer/ClassLoader.php:427
427: $includeFile($file);

➡ #4 D:/Agro/Agronom/app/VkBot/VkBot.php:38
38: $bot = Bot::create($vk);

#5 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/ControllerDispatcher.php:46
46: return $controller->{$method}(...array_values($parameters));

#6 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:276
276: return $this->controllerDispatcher()->dispatch(

#7 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:216
216: return $this->runController();

#8 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
834: $request, $route->run()

#9 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#10 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php:52
52: return $next($request);

#11 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#12 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php:104
104: return tap($next($request), function ($response) use ($request) {

#13 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#14 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/View/Middleware/ShareErrorsFromSession.php:48
48: return $next($request);

#15 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#16 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:120
120: $response = $next($request);

#17 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:63
63: return $this->handleStatefulRequest($request, $session, $next);

#18 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#19 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/AddQueuedCookiesToResponse.php:36
36: $response = $next($request);

#20 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#21 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/EncryptCookies.php:74
74: return $this->encrypt($next($this->decrypt($request)));

#22 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#23 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#24 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:833
833: ->then(fn ($request) => $this->prepareResponse(

#25 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:812
812: $this->runRouteWithinStack($route, $request)

#26 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:776
776: return $this->runRoute($request, $this->findRoute($request));

#27 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:765
765: return $this->dispatchToRoute($request);

#28 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:200
200: return $this->router->dispatch($request);

#29 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#30 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#31 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php:31
31: return parent::handle($request, $next);

#32 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#33 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#34 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:51
51: return parent::handle($request, $next);

#35 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#36 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php:27
27: return $next($request);

#37 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#38 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php:110
110: return $next($request);

#39 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#40 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php:61
61: return $next($request);

#41 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#42 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php:58
58: return $next($request);

#43 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#44 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php:22
22: return $next($request);

#45 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#46 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php:28
28: return $next($request);

#47 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#48 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#49 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:175
175: ->then($this->dispatchToRouter());

#50 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:144
144: $response = $this->sendRequestThroughRouter($request);

#51 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #52 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#53 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:40:36
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:47:07
⚠️Notice: Non-canonical cast (double) is deprecated, use the (float) cast instead

#0 D:/Agro/Agronom/vendor/digitalstars/simplevk/src/Bot.php:446
446: $result_parse[] = (double)$number_temp;

#1 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#2 D:/Agro/Agronom/vendor/composer/ClassLoader.php:576
576: include $file;

#3 D:/Agro/Agronom/vendor/composer/ClassLoader.php:427
427: $includeFile($file);

➡ #4 D:/Agro/Agronom/app/VkBot/VkBot.php:38
38: $bot = Bot::create($vk);

#5 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/ControllerDispatcher.php:46
46: return $controller->{$method}(...array_values($parameters));

#6 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:276
276: return $this->controllerDispatcher()->dispatch(

#7 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Route.php:216
216: return $this->runController();

#8 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
834: $request, $route->run()

#9 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#10 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php:52
52: return $next($request);

#11 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#12 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php:104
104: return tap($next($request), function ($response) use ($request) {

#13 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#14 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/View/Middleware/ShareErrorsFromSession.php:48
48: return $next($request);

#15 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#16 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:120
120: $response = $next($request);

#17 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:63
63: return $this->handleStatefulRequest($request, $session, $next);

#18 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#19 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/AddQueuedCookiesToResponse.php:36
36: $response = $next($request);

#20 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#21 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Cookie/Middleware/EncryptCookies.php:74
74: return $this->encrypt($next($this->decrypt($request)));

#22 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#23 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#24 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:833
833: ->then(fn ($request) => $this->prepareResponse(

#25 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:812
812: $this->runRouteWithinStack($route, $request)

#26 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:776
776: return $this->runRoute($request, $this->findRoute($request));

#27 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Routing/Router.php:765
765: return $this->dispatchToRoute($request);

#28 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:200
200: return $this->router->dispatch($request);

#29 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
180: return $destination($passable);

#30 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#31 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php:31
31: return parent::handle($request, $next);

#32 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#33 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
38: return $next($request);

#34 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:51
51: return parent::handle($request, $next);

#35 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#36 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php:27
27: return $next($request);

#37 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#38 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php:110
110: return $next($request);

#39 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#40 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php:61
61: return $next($request);

#41 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#42 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php:58
58: return $next($request);

#43 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#44 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php:22
22: return $next($request);

#45 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#46 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php:28
28: return $next($request);

#47 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
219: ? $pipe->{$this->method}(...$parameters)

#48 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
137: : $pipeline($this->passable);

#49 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:175
175: ->then($this->dispatchToRouter());

#50 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:144
144: $response = $this->sendRequestThroughRouter($request);

#51 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #52 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#53 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



[Exception] 25.10.2026 21:47:11
⚠️Warning: Cannot modify header information - headers already sent by (output started at D:\Agro\Agronom\vendor\digitalstars\simplevk\src\SimpleVK.php:1061)

#0 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:328
328: header(\sprintf('HTTP/%s %s %s', $this->version, $statusCode, $this->statusText), true, $statusCode);

#1 D:/Agro/Agronom/vendor/symfony/http-foundation/Response.php:407
407: $this->sendHeaders();

#2 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
1228: $response = $kernel->handle($request)->send();

➡ #3 D:/Agro/Agronom/public/index.php:20
20: $app->handleRequest(Request::capture());

#4 D:/Agro/Agronom/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23
23: require_once $publicPath.'/index.php';



