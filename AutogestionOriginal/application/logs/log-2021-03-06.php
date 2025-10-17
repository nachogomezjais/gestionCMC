<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

INFO - 2021-03-06 00:01:22 --> Config Class Initialized
INFO - 2021-03-06 00:01:22 --> Hooks Class Initialized
DEBUG - 2021-03-06 00:01:22 --> UTF-8 Support Enabled
INFO - 2021-03-06 00:01:22 --> Utf8 Class Initialized
INFO - 2021-03-06 00:01:22 --> URI Class Initialized
INFO - 2021-03-06 00:01:22 --> Router Class Initialized
INFO - 2021-03-06 00:01:22 --> Output Class Initialized
INFO - 2021-03-06 00:01:22 --> Security Class Initialized
DEBUG - 2021-03-06 00:01:22 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 00:01:22 --> Input Class Initialized
INFO - 2021-03-06 00:01:22 --> Language Class Initialized
INFO - 2021-03-06 00:01:22 --> Loader Class Initialized
INFO - 2021-03-06 00:01:22 --> Helper loaded: url_helper
INFO - 2021-03-06 00:01:22 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 00:01:22 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 00:01:22 --> Database Driver Class Initialized
INFO - 2021-03-06 00:01:22 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 00:01:22 --> Controller Class Initialized
DEBUG - 2021-03-06 00:01:22 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 00:01:22 --> Email Class Initialized
INFO - 2021-03-06 00:01:22 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 00:01:22 --> Helper loaded: cookie_helper
INFO - 2021-03-06 00:01:22 --> Helper loaded: language_helper
DEBUG - 2021-03-06 00:01:22 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 00:01:22 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 00:01:22 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 00:01:22 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 00:01:22 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 00:01:22 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 00:01:22 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 00:01:22 --> resu factu
ERROR - 2021-03-06 00:01:22 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '12'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '295'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 00:01:22 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 00:01:22 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 00:01:22 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 00:01:22 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 00:01:22 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 00:01:22 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 00:01:22 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 00:01:22 --> Final output sent to browser
DEBUG - 2021-03-06 00:01:22 --> Total execution time: 0.0389
INFO - 2021-03-06 06:28:53 --> Config Class Initialized
INFO - 2021-03-06 06:28:53 --> Hooks Class Initialized
DEBUG - 2021-03-06 06:28:53 --> UTF-8 Support Enabled
INFO - 2021-03-06 06:28:53 --> Utf8 Class Initialized
INFO - 2021-03-06 06:28:53 --> URI Class Initialized
INFO - 2021-03-06 06:28:53 --> Router Class Initialized
INFO - 2021-03-06 06:28:53 --> Output Class Initialized
INFO - 2021-03-06 06:28:53 --> Security Class Initialized
DEBUG - 2021-03-06 06:28:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 06:28:53 --> Input Class Initialized
INFO - 2021-03-06 06:28:53 --> Language Class Initialized
ERROR - 2021-03-06 06:28:53 --> 404 Page Not Found: Wp-loginphp/index
INFO - 2021-03-06 08:17:29 --> Config Class Initialized
INFO - 2021-03-06 08:17:29 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:17:29 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:17:29 --> Utf8 Class Initialized
INFO - 2021-03-06 08:17:29 --> URI Class Initialized
INFO - 2021-03-06 08:17:29 --> Router Class Initialized
INFO - 2021-03-06 08:17:29 --> Output Class Initialized
INFO - 2021-03-06 08:17:29 --> Security Class Initialized
DEBUG - 2021-03-06 08:17:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:17:29 --> Input Class Initialized
INFO - 2021-03-06 08:17:29 --> Language Class Initialized
INFO - 2021-03-06 08:17:29 --> Loader Class Initialized
INFO - 2021-03-06 08:17:29 --> Helper loaded: url_helper
INFO - 2021-03-06 08:17:29 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:17:29 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:17:29 --> Database Driver Class Initialized
INFO - 2021-03-06 08:17:29 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:17:29 --> Controller Class Initialized
DEBUG - 2021-03-06 08:17:29 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:17:29 --> Email Class Initialized
INFO - 2021-03-06 08:17:29 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:17:29 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:17:29 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:17:29 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:17:29 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:17:29 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:17:29 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:17:29 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:17:29 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 08:17:29 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:17:29 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 08:17:29 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:17:29 --> Config Class Initialized
INFO - 2021-03-06 08:17:29 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:17:29 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:17:29 --> Utf8 Class Initialized
INFO - 2021-03-06 08:17:29 --> URI Class Initialized
INFO - 2021-03-06 08:17:29 --> Router Class Initialized
INFO - 2021-03-06 08:17:29 --> Output Class Initialized
INFO - 2021-03-06 08:17:29 --> Security Class Initialized
DEBUG - 2021-03-06 08:17:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:17:29 --> Input Class Initialized
INFO - 2021-03-06 08:17:29 --> Language Class Initialized
INFO - 2021-03-06 08:17:29 --> Loader Class Initialized
INFO - 2021-03-06 08:17:29 --> Helper loaded: url_helper
INFO - 2021-03-06 08:17:29 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:17:29 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:17:29 --> Database Driver Class Initialized
INFO - 2021-03-06 08:17:29 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:17:29 --> Controller Class Initialized
INFO - 2021-03-06 08:17:29 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:17:29 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:17:29 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:17:29 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:17:29 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:17:29 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 08:17:29 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:17:29 --> Email Class Initialized
INFO - 2021-03-06 08:17:29 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:17:29 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:17:29 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:17:29 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:17:29 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:17:29 --> Helper loaded: form_helper
INFO - 2021-03-06 08:17:29 --> Form Validation Class Initialized
INFO - 2021-03-06 08:17:29 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 08:17:29 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:17:29 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 08:17:29 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 08:17:29 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 08:17:29 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 08:17:29 --> Final output sent to browser
DEBUG - 2021-03-06 08:17:29 --> Total execution time: 0.0164
INFO - 2021-03-06 08:49:24 --> Config Class Initialized
INFO - 2021-03-06 08:49:24 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:49:24 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:49:24 --> Utf8 Class Initialized
INFO - 2021-03-06 08:49:24 --> URI Class Initialized
DEBUG - 2021-03-06 08:49:24 --> No URI present. Default controller set.
INFO - 2021-03-06 08:49:24 --> Router Class Initialized
INFO - 2021-03-06 08:49:24 --> Output Class Initialized
INFO - 2021-03-06 08:49:24 --> Security Class Initialized
DEBUG - 2021-03-06 08:49:24 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:49:24 --> Input Class Initialized
INFO - 2021-03-06 08:49:24 --> Language Class Initialized
INFO - 2021-03-06 08:49:24 --> Loader Class Initialized
INFO - 2021-03-06 08:49:24 --> Helper loaded: url_helper
INFO - 2021-03-06 08:49:24 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:49:24 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:49:24 --> Database Driver Class Initialized
INFO - 2021-03-06 08:49:24 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:49:24 --> Controller Class Initialized
INFO - 2021-03-06 08:49:24 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:49:24 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:49:24 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:49:24 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:49:24 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:49:24 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 08:49:24 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:49:24 --> Email Class Initialized
INFO - 2021-03-06 08:49:24 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:49:24 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:49:24 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:49:24 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:49:24 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:49:24 --> Helper loaded: form_helper
INFO - 2021-03-06 08:49:24 --> Form Validation Class Initialized
INFO - 2021-03-06 08:49:24 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 08:49:24 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:49:24 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 08:49:24 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 08:49:24 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 08:49:24 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 08:49:24 --> Final output sent to browser
DEBUG - 2021-03-06 08:49:24 --> Total execution time: 0.0082
INFO - 2021-03-06 08:49:28 --> Config Class Initialized
INFO - 2021-03-06 08:49:28 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:49:28 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:49:28 --> Utf8 Class Initialized
INFO - 2021-03-06 08:49:28 --> URI Class Initialized
DEBUG - 2021-03-06 08:49:28 --> No URI present. Default controller set.
INFO - 2021-03-06 08:49:28 --> Router Class Initialized
INFO - 2021-03-06 08:49:28 --> Output Class Initialized
INFO - 2021-03-06 08:49:28 --> Security Class Initialized
DEBUG - 2021-03-06 08:49:28 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:49:28 --> Input Class Initialized
INFO - 2021-03-06 08:49:28 --> Language Class Initialized
INFO - 2021-03-06 08:49:28 --> Loader Class Initialized
INFO - 2021-03-06 08:49:28 --> Helper loaded: url_helper
INFO - 2021-03-06 08:49:28 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:49:28 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:49:28 --> Database Driver Class Initialized
INFO - 2021-03-06 08:49:28 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:49:28 --> Controller Class Initialized
INFO - 2021-03-06 08:49:28 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:49:28 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:49:28 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:49:28 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:49:28 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:49:28 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 08:49:28 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:49:28 --> Email Class Initialized
INFO - 2021-03-06 08:49:28 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:49:28 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:49:28 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:49:28 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:49:28 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:49:28 --> Helper loaded: form_helper
INFO - 2021-03-06 08:49:28 --> Form Validation Class Initialized
INFO - 2021-03-06 08:49:28 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 08:49:28 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:49:28 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 08:49:28 --> Helper loaded: date_helper
INFO - 2021-03-06 08:49:28 --> Config Class Initialized
INFO - 2021-03-06 08:49:28 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:49:28 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:49:28 --> Utf8 Class Initialized
INFO - 2021-03-06 08:49:28 --> URI Class Initialized
INFO - 2021-03-06 08:49:28 --> Router Class Initialized
INFO - 2021-03-06 08:49:28 --> Output Class Initialized
INFO - 2021-03-06 08:49:28 --> Security Class Initialized
DEBUG - 2021-03-06 08:49:28 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:49:28 --> Input Class Initialized
INFO - 2021-03-06 08:49:28 --> Language Class Initialized
INFO - 2021-03-06 08:49:28 --> Loader Class Initialized
INFO - 2021-03-06 08:49:28 --> Helper loaded: url_helper
INFO - 2021-03-06 08:49:28 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:49:28 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:49:28 --> Database Driver Class Initialized
INFO - 2021-03-06 08:49:28 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:49:28 --> Controller Class Initialized
INFO - 2021-03-06 08:49:28 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:49:28 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:49:28 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:49:28 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:49:28 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:49:28 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 08:49:28 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:49:28 --> Email Class Initialized
INFO - 2021-03-06 08:49:28 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:49:28 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:49:28 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:49:28 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:49:28 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:49:28 --> Helper loaded: form_helper
INFO - 2021-03-06 08:49:28 --> Form Validation Class Initialized
INFO - 2021-03-06 08:49:28 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 08:49:28 --> matri prov
ERROR - 2021-03-06 08:49:28 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '1120'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 08:49:28 --> usu osep
ERROR - 2021-03-06 08:49:28 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '2111'
INFO - 2021-03-06 08:49:28 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 08:49:28 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 08:49:28 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 08:49:28 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 08:49:28 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 08:49:28 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 08:49:28 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 08:49:28 --> Final output sent to browser
DEBUG - 2021-03-06 08:49:28 --> Total execution time: 0.0122
INFO - 2021-03-06 08:49:42 --> Config Class Initialized
INFO - 2021-03-06 08:49:42 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:49:42 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:49:42 --> Utf8 Class Initialized
INFO - 2021-03-06 08:49:42 --> URI Class Initialized
INFO - 2021-03-06 08:49:42 --> Router Class Initialized
INFO - 2021-03-06 08:49:42 --> Output Class Initialized
INFO - 2021-03-06 08:49:42 --> Security Class Initialized
DEBUG - 2021-03-06 08:49:42 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:49:42 --> Input Class Initialized
INFO - 2021-03-06 08:49:42 --> Language Class Initialized
INFO - 2021-03-06 08:49:42 --> Loader Class Initialized
INFO - 2021-03-06 08:49:42 --> Helper loaded: url_helper
INFO - 2021-03-06 08:49:42 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:49:42 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:49:42 --> Database Driver Class Initialized
INFO - 2021-03-06 08:49:42 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:49:42 --> Controller Class Initialized
DEBUG - 2021-03-06 08:49:42 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:49:42 --> Email Class Initialized
INFO - 2021-03-06 08:49:42 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:49:42 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:49:42 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:49:42 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:49:42 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:49:42 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:49:42 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:49:42 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:49:42 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 08:49:42 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:49:42 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 08:49:42 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 08:49:42 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 08:49:42 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 08:49:42 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 08:49:42 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 08:49:42 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 08:49:42 --> Final output sent to browser
DEBUG - 2021-03-06 08:49:42 --> Total execution time: 0.0099
INFO - 2021-03-06 08:49:43 --> Config Class Initialized
INFO - 2021-03-06 08:49:43 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:49:43 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:49:43 --> Utf8 Class Initialized
INFO - 2021-03-06 08:49:43 --> URI Class Initialized
INFO - 2021-03-06 08:49:43 --> Router Class Initialized
INFO - 2021-03-06 08:49:43 --> Output Class Initialized
INFO - 2021-03-06 08:49:43 --> Security Class Initialized
DEBUG - 2021-03-06 08:49:43 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:49:43 --> Input Class Initialized
INFO - 2021-03-06 08:49:43 --> Language Class Initialized
INFO - 2021-03-06 08:49:43 --> Loader Class Initialized
INFO - 2021-03-06 08:49:43 --> Helper loaded: url_helper
INFO - 2021-03-06 08:49:43 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:49:43 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:49:43 --> Database Driver Class Initialized
INFO - 2021-03-06 08:49:43 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:49:43 --> Controller Class Initialized
DEBUG - 2021-03-06 08:49:43 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:49:43 --> Email Class Initialized
INFO - 2021-03-06 08:49:43 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:49:43 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:49:43 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:49:43 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:49:43 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:49:43 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:49:43 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:49:43 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:49:43 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 08:49:43 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:49:49 --> Config Class Initialized
INFO - 2021-03-06 08:49:49 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:49:49 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:49:49 --> Utf8 Class Initialized
INFO - 2021-03-06 08:49:49 --> URI Class Initialized
INFO - 2021-03-06 08:49:49 --> Router Class Initialized
INFO - 2021-03-06 08:49:49 --> Output Class Initialized
INFO - 2021-03-06 08:49:49 --> Security Class Initialized
DEBUG - 2021-03-06 08:49:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:49:49 --> Input Class Initialized
INFO - 2021-03-06 08:49:49 --> Language Class Initialized
INFO - 2021-03-06 08:49:49 --> Loader Class Initialized
INFO - 2021-03-06 08:49:49 --> Helper loaded: url_helper
INFO - 2021-03-06 08:49:49 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:49:49 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:49:49 --> Database Driver Class Initialized
INFO - 2021-03-06 08:49:49 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:49:49 --> Controller Class Initialized
DEBUG - 2021-03-06 08:49:49 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:49:49 --> Email Class Initialized
INFO - 2021-03-06 08:49:49 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:49:49 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:49:49 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:49:49 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:49:49 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:49:49 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:49:49 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:49:49 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:49:49 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 08:49:49 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:49:58 --> Config Class Initialized
INFO - 2021-03-06 08:49:58 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:49:58 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:49:58 --> Utf8 Class Initialized
INFO - 2021-03-06 08:49:58 --> URI Class Initialized
INFO - 2021-03-06 08:49:58 --> Router Class Initialized
INFO - 2021-03-06 08:49:58 --> Output Class Initialized
INFO - 2021-03-06 08:49:58 --> Security Class Initialized
DEBUG - 2021-03-06 08:49:58 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:49:58 --> Input Class Initialized
INFO - 2021-03-06 08:49:58 --> Language Class Initialized
INFO - 2021-03-06 08:49:58 --> Loader Class Initialized
INFO - 2021-03-06 08:49:58 --> Helper loaded: url_helper
INFO - 2021-03-06 08:49:58 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:49:58 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:49:58 --> Database Driver Class Initialized
INFO - 2021-03-06 08:49:58 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:49:58 --> Controller Class Initialized
DEBUG - 2021-03-06 08:49:58 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:49:58 --> Email Class Initialized
INFO - 2021-03-06 08:49:58 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:49:58 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:49:58 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:49:58 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:49:58 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:49:58 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:49:58 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:49:58 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:49:58 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 08:49:58 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:50:13 --> Config Class Initialized
INFO - 2021-03-06 08:50:13 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:50:13 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:50:13 --> Utf8 Class Initialized
INFO - 2021-03-06 08:50:13 --> URI Class Initialized
INFO - 2021-03-06 08:50:13 --> Router Class Initialized
INFO - 2021-03-06 08:50:13 --> Output Class Initialized
INFO - 2021-03-06 08:50:13 --> Security Class Initialized
DEBUG - 2021-03-06 08:50:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:50:13 --> Input Class Initialized
INFO - 2021-03-06 08:50:13 --> Language Class Initialized
INFO - 2021-03-06 08:50:13 --> Loader Class Initialized
INFO - 2021-03-06 08:50:13 --> Helper loaded: url_helper
INFO - 2021-03-06 08:50:13 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:50:13 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:50:13 --> Database Driver Class Initialized
INFO - 2021-03-06 08:50:13 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:50:13 --> Controller Class Initialized
DEBUG - 2021-03-06 08:50:13 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:50:13 --> Email Class Initialized
INFO - 2021-03-06 08:50:13 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:50:13 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:50:13 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:50:13 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:50:13 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:50:13 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:50:13 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:50:13 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:50:13 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 08:50:13 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:50:29 --> Config Class Initialized
INFO - 2021-03-06 08:50:29 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:50:29 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:50:29 --> Utf8 Class Initialized
INFO - 2021-03-06 08:50:29 --> URI Class Initialized
INFO - 2021-03-06 08:50:29 --> Router Class Initialized
INFO - 2021-03-06 08:50:29 --> Output Class Initialized
INFO - 2021-03-06 08:50:29 --> Security Class Initialized
DEBUG - 2021-03-06 08:50:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:50:29 --> Input Class Initialized
INFO - 2021-03-06 08:50:29 --> Language Class Initialized
INFO - 2021-03-06 08:50:29 --> Loader Class Initialized
INFO - 2021-03-06 08:50:29 --> Helper loaded: url_helper
INFO - 2021-03-06 08:50:29 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:50:29 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:50:29 --> Database Driver Class Initialized
INFO - 2021-03-06 08:50:29 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:50:29 --> Controller Class Initialized
DEBUG - 2021-03-06 08:50:29 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:50:29 --> Email Class Initialized
INFO - 2021-03-06 08:50:29 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:50:29 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:50:29 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:50:29 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:50:29 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:50:29 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:50:29 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:50:29 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:50:29 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:50:29 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:50:29 --> File loaded: /home/auto/public_html/application/views/resumen/resuliqanual_b4.php
INFO - 2021-03-06 08:50:29 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 08:50:29 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 08:50:29 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 08:50:29 --> File loaded: /home/auto/public_html/application/views/resumen/resuliqanual_js.php
INFO - 2021-03-06 08:50:29 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 08:50:29 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 08:50:29 --> Final output sent to browser
DEBUG - 2021-03-06 08:50:29 --> Total execution time: 0.0100
INFO - 2021-03-06 08:50:29 --> Config Class Initialized
INFO - 2021-03-06 08:50:29 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:50:29 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:50:29 --> Utf8 Class Initialized
INFO - 2021-03-06 08:50:29 --> URI Class Initialized
INFO - 2021-03-06 08:50:29 --> Router Class Initialized
INFO - 2021-03-06 08:50:29 --> Output Class Initialized
INFO - 2021-03-06 08:50:29 --> Security Class Initialized
DEBUG - 2021-03-06 08:50:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:50:29 --> Input Class Initialized
INFO - 2021-03-06 08:50:29 --> Language Class Initialized
INFO - 2021-03-06 08:50:29 --> Loader Class Initialized
INFO - 2021-03-06 08:50:29 --> Helper loaded: url_helper
INFO - 2021-03-06 08:50:29 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:50:29 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:50:29 --> Database Driver Class Initialized
INFO - 2021-03-06 08:50:30 --> Config Class Initialized
INFO - 2021-03-06 08:50:30 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:50:30 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:50:30 --> Utf8 Class Initialized
INFO - 2021-03-06 08:50:30 --> URI Class Initialized
INFO - 2021-03-06 08:50:30 --> Router Class Initialized
INFO - 2021-03-06 08:50:30 --> Output Class Initialized
INFO - 2021-03-06 08:50:30 --> Security Class Initialized
DEBUG - 2021-03-06 08:50:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:50:30 --> Input Class Initialized
INFO - 2021-03-06 08:50:30 --> Language Class Initialized
INFO - 2021-03-06 08:50:30 --> Loader Class Initialized
INFO - 2021-03-06 08:50:30 --> Helper loaded: url_helper
INFO - 2021-03-06 08:50:30 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:50:30 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:50:30 --> Database Driver Class Initialized
INFO - 2021-03-06 08:50:30 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:50:30 --> Controller Class Initialized
DEBUG - 2021-03-06 08:50:30 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:50:30 --> Email Class Initialized
INFO - 2021-03-06 08:50:30 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:50:30 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:50:30 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:50:30 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:50:30 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:50:30 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:50:30 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:50:30 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:50:30 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:50:30 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:50:30 --> Final output sent to browser
DEBUG - 2021-03-06 08:50:30 --> Total execution time: 0.1345
INFO - 2021-03-06 08:50:30 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:50:30 --> Controller Class Initialized
DEBUG - 2021-03-06 08:50:30 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:50:30 --> Email Class Initialized
INFO - 2021-03-06 08:50:30 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:50:30 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:50:30 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:50:30 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:50:30 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:50:30 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:50:30 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:50:30 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:50:30 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:50:30 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 08:50:30 --> en resuliq anaul
ERROR - 2021-03-06 08:50:30 --> SELECT Mes_Liqui, Anio_Liqui, Nro_Liqui, sum(TUH) as tothon, sum(TUG) as totga, sum(TUH) + sum(TUG) as total
FROM `liquidacion_OS`
WHERE `IDNroInscripcionEfector` = '387'
AND  (`Anio_Liqui` = 2021)
GROUP BY `Anio_Liqui`, `Mes_Liqui`, `Nro_Liqui`
ORDER BY `Mes_Liqui` ASC
 LIMIT 40
INFO - 2021-03-06 08:50:30 --> Final output sent to browser
DEBUG - 2021-03-06 08:50:30 --> Total execution time: 0.1957
INFO - 2021-03-06 08:50:58 --> Config Class Initialized
INFO - 2021-03-06 08:50:58 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:50:58 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:50:58 --> Utf8 Class Initialized
INFO - 2021-03-06 08:50:58 --> URI Class Initialized
INFO - 2021-03-06 08:50:58 --> Router Class Initialized
INFO - 2021-03-06 08:50:58 --> Output Class Initialized
INFO - 2021-03-06 08:50:58 --> Security Class Initialized
DEBUG - 2021-03-06 08:50:58 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:50:58 --> Input Class Initialized
INFO - 2021-03-06 08:50:58 --> Language Class Initialized
INFO - 2021-03-06 08:50:58 --> Loader Class Initialized
INFO - 2021-03-06 08:50:58 --> Helper loaded: url_helper
INFO - 2021-03-06 08:50:58 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:50:58 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:50:58 --> Database Driver Class Initialized
INFO - 2021-03-06 08:50:58 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:50:58 --> Controller Class Initialized
DEBUG - 2021-03-06 08:50:58 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:50:58 --> Email Class Initialized
INFO - 2021-03-06 08:50:58 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:50:58 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:50:58 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:50:58 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:50:58 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:50:58 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:50:58 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:50:58 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:50:58 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:50:58 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:50:58 --> File loaded: /home/auto/public_html/application/views/resumen/resudescanual_b4.php
INFO - 2021-03-06 08:50:58 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 08:50:58 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 08:50:58 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 08:50:58 --> File loaded: /home/auto/public_html/application/views/resumen/resudescanual_js.php
INFO - 2021-03-06 08:50:58 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 08:50:58 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 08:50:58 --> Final output sent to browser
DEBUG - 2021-03-06 08:50:58 --> Total execution time: 0.0085
INFO - 2021-03-06 08:50:59 --> Config Class Initialized
INFO - 2021-03-06 08:50:59 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:50:59 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:50:59 --> Utf8 Class Initialized
INFO - 2021-03-06 08:50:59 --> URI Class Initialized
INFO - 2021-03-06 08:50:59 --> Router Class Initialized
INFO - 2021-03-06 08:50:59 --> Output Class Initialized
INFO - 2021-03-06 08:50:59 --> Security Class Initialized
DEBUG - 2021-03-06 08:50:59 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:50:59 --> Input Class Initialized
INFO - 2021-03-06 08:50:59 --> Language Class Initialized
INFO - 2021-03-06 08:50:59 --> Loader Class Initialized
INFO - 2021-03-06 08:50:59 --> Helper loaded: url_helper
INFO - 2021-03-06 08:50:59 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:50:59 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:50:59 --> Database Driver Class Initialized
INFO - 2021-03-06 08:50:59 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:50:59 --> Controller Class Initialized
DEBUG - 2021-03-06 08:50:59 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:50:59 --> Email Class Initialized
INFO - 2021-03-06 08:50:59 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:50:59 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:50:59 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:50:59 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:50:59 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:50:59 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:50:59 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:50:59 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:50:59 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:50:59 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:50:59 --> Final output sent to browser
DEBUG - 2021-03-06 08:50:59 --> Total execution time: 0.0079
INFO - 2021-03-06 08:50:59 --> Config Class Initialized
INFO - 2021-03-06 08:50:59 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:50:59 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:50:59 --> Utf8 Class Initialized
INFO - 2021-03-06 08:50:59 --> URI Class Initialized
INFO - 2021-03-06 08:50:59 --> Router Class Initialized
INFO - 2021-03-06 08:50:59 --> Output Class Initialized
INFO - 2021-03-06 08:50:59 --> Security Class Initialized
DEBUG - 2021-03-06 08:50:59 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:50:59 --> Input Class Initialized
INFO - 2021-03-06 08:50:59 --> Language Class Initialized
INFO - 2021-03-06 08:50:59 --> Loader Class Initialized
INFO - 2021-03-06 08:50:59 --> Helper loaded: url_helper
INFO - 2021-03-06 08:50:59 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:50:59 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:50:59 --> Database Driver Class Initialized
INFO - 2021-03-06 08:50:59 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:50:59 --> Controller Class Initialized
DEBUG - 2021-03-06 08:50:59 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:50:59 --> Email Class Initialized
INFO - 2021-03-06 08:50:59 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:50:59 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:50:59 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:50:59 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:50:59 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:50:59 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:50:59 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:50:59 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:50:59 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:50:59 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 08:50:59 --> en resuliq anaul
ERROR - 2021-03-06 08:50:59 --> SELECT Anio_Liqui, Cod_Descu, Descuento, sum(Importe) as totdescu
FROM `liquidacion_descuentos`
WHERE `IDNroInscripcionEfector` = '387'
AND  (`Anio_Liqui` = 2021)
GROUP BY `Anio_Liqui`, `Cod_Descu`
ORDER BY `Anio_Liqui` ASC
 LIMIT 40
INFO - 2021-03-06 08:50:59 --> Final output sent to browser
DEBUG - 2021-03-06 08:50:59 --> Total execution time: 0.0074
INFO - 2021-03-06 08:51:30 --> Config Class Initialized
INFO - 2021-03-06 08:51:30 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:51:30 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:51:30 --> Utf8 Class Initialized
INFO - 2021-03-06 08:51:30 --> URI Class Initialized
INFO - 2021-03-06 08:51:30 --> Router Class Initialized
INFO - 2021-03-06 08:51:30 --> Output Class Initialized
INFO - 2021-03-06 08:51:30 --> Security Class Initialized
DEBUG - 2021-03-06 08:51:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:51:30 --> Input Class Initialized
INFO - 2021-03-06 08:51:30 --> Language Class Initialized
INFO - 2021-03-06 08:51:30 --> Loader Class Initialized
INFO - 2021-03-06 08:51:30 --> Helper loaded: url_helper
INFO - 2021-03-06 08:51:30 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:51:30 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:51:30 --> Database Driver Class Initialized
INFO - 2021-03-06 08:51:30 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:51:30 --> Controller Class Initialized
DEBUG - 2021-03-06 08:51:30 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:51:30 --> Email Class Initialized
INFO - 2021-03-06 08:51:30 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:51:30 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:51:30 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:51:30 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:51:30 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:51:30 --> File loaded: /home/auto/public_html/application/views/resumen/resuliqanual_b4.php
INFO - 2021-03-06 08:51:30 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 08:51:30 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 08:51:30 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 08:51:30 --> File loaded: /home/auto/public_html/application/views/resumen/resuliqanual_js.php
INFO - 2021-03-06 08:51:30 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 08:51:30 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 08:51:30 --> Final output sent to browser
DEBUG - 2021-03-06 08:51:30 --> Total execution time: 0.0077
INFO - 2021-03-06 08:51:30 --> Config Class Initialized
INFO - 2021-03-06 08:51:30 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:51:30 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:51:30 --> Utf8 Class Initialized
INFO - 2021-03-06 08:51:30 --> URI Class Initialized
INFO - 2021-03-06 08:51:30 --> Router Class Initialized
INFO - 2021-03-06 08:51:30 --> Output Class Initialized
INFO - 2021-03-06 08:51:30 --> Security Class Initialized
DEBUG - 2021-03-06 08:51:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:51:30 --> Input Class Initialized
INFO - 2021-03-06 08:51:30 --> Language Class Initialized
INFO - 2021-03-06 08:51:30 --> Loader Class Initialized
INFO - 2021-03-06 08:51:30 --> Helper loaded: url_helper
INFO - 2021-03-06 08:51:30 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:51:30 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:51:30 --> Database Driver Class Initialized
INFO - 2021-03-06 08:51:30 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:51:30 --> Controller Class Initialized
DEBUG - 2021-03-06 08:51:30 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:51:30 --> Email Class Initialized
INFO - 2021-03-06 08:51:30 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:51:30 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:51:30 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:51:30 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:51:30 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:51:30 --> Final output sent to browser
DEBUG - 2021-03-06 08:51:30 --> Total execution time: 0.0061
INFO - 2021-03-06 08:51:30 --> Config Class Initialized
INFO - 2021-03-06 08:51:30 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:51:30 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:51:30 --> Utf8 Class Initialized
INFO - 2021-03-06 08:51:30 --> URI Class Initialized
INFO - 2021-03-06 08:51:30 --> Router Class Initialized
INFO - 2021-03-06 08:51:30 --> Output Class Initialized
INFO - 2021-03-06 08:51:30 --> Security Class Initialized
DEBUG - 2021-03-06 08:51:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:51:30 --> Input Class Initialized
INFO - 2021-03-06 08:51:30 --> Language Class Initialized
INFO - 2021-03-06 08:51:30 --> Loader Class Initialized
INFO - 2021-03-06 08:51:30 --> Helper loaded: url_helper
INFO - 2021-03-06 08:51:30 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:51:30 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:51:30 --> Database Driver Class Initialized
INFO - 2021-03-06 08:51:30 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:51:30 --> Controller Class Initialized
DEBUG - 2021-03-06 08:51:30 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:51:30 --> Email Class Initialized
INFO - 2021-03-06 08:51:30 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:51:30 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:51:30 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:51:30 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:51:30 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:51:30 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 08:51:30 --> en resuliq anaul
ERROR - 2021-03-06 08:51:30 --> SELECT Mes_Liqui, Anio_Liqui, Nro_Liqui, sum(TUH) as tothon, sum(TUG) as totga, sum(TUH) + sum(TUG) as total
FROM `liquidacion_OS`
WHERE `IDNroInscripcionEfector` = '387'
AND  (`Anio_Liqui` = 2021)
GROUP BY `Anio_Liqui`, `Mes_Liqui`, `Nro_Liqui`
ORDER BY `Mes_Liqui` ASC
 LIMIT 40
INFO - 2021-03-06 08:51:30 --> Final output sent to browser
DEBUG - 2021-03-06 08:51:30 --> Total execution time: 0.0063
INFO - 2021-03-06 08:51:32 --> Config Class Initialized
INFO - 2021-03-06 08:51:32 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:51:32 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:51:32 --> Utf8 Class Initialized
INFO - 2021-03-06 08:51:32 --> URI Class Initialized
INFO - 2021-03-06 08:51:32 --> Router Class Initialized
INFO - 2021-03-06 08:51:32 --> Output Class Initialized
INFO - 2021-03-06 08:51:32 --> Security Class Initialized
DEBUG - 2021-03-06 08:51:32 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:51:32 --> Input Class Initialized
INFO - 2021-03-06 08:51:32 --> Language Class Initialized
INFO - 2021-03-06 08:51:32 --> Loader Class Initialized
INFO - 2021-03-06 08:51:32 --> Helper loaded: url_helper
INFO - 2021-03-06 08:51:32 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:51:32 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:51:32 --> Database Driver Class Initialized
INFO - 2021-03-06 08:51:32 --> Config Class Initialized
INFO - 2021-03-06 08:51:32 --> Hooks Class Initialized
INFO - 2021-03-06 08:51:32 --> Session: Class initialized using 'database' driver.
DEBUG - 2021-03-06 08:51:32 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:51:32 --> Controller Class Initialized
INFO - 2021-03-06 08:51:32 --> Utf8 Class Initialized
INFO - 2021-03-06 08:51:32 --> URI Class Initialized
DEBUG - 2021-03-06 08:51:32 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:51:32 --> Router Class Initialized
INFO - 2021-03-06 08:51:32 --> Email Class Initialized
INFO - 2021-03-06 08:51:32 --> Output Class Initialized
INFO - 2021-03-06 08:51:32 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:51:32 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:51:32 --> Security Class Initialized
INFO - 2021-03-06 08:51:32 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:51:32 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2021-03-06 08:51:32 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:51:32 --> Input Class Initialized
INFO - 2021-03-06 08:51:32 --> Language Class Initialized
INFO - 2021-03-06 08:51:32 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:51:32 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:51:32 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:51:32 --> Loader Class Initialized
INFO - 2021-03-06 08:51:32 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:51:32 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:51:32 --> Helper loaded: url_helper
INFO - 2021-03-06 08:51:32 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:51:32 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:51:32 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:51:32 --> Database Driver Class Initialized
ERROR - 2021-03-06 08:51:32 --> en resuliq anaul
ERROR - 2021-03-06 08:51:32 --> SELECT Mes_Liqui, Anio_Liqui, Nro_Liqui, sum(TUH) as tothon, sum(TUG) as totga, sum(TUH) + sum(TUG) as total
FROM `liquidacion_OS`
WHERE `IDNroInscripcionEfector` = '387'
AND  (`Anio_Liqui` = 2021)
GROUP BY `Anio_Liqui`, `Mes_Liqui`, `Nro_Liqui`
ORDER BY `Mes_Liqui` ASC
 LIMIT 40
INFO - 2021-03-06 08:51:32 --> Final output sent to browser
DEBUG - 2021-03-06 08:51:32 --> Total execution time: 0.0062
INFO - 2021-03-06 08:51:32 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:51:32 --> Controller Class Initialized
DEBUG - 2021-03-06 08:51:32 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:51:32 --> Email Class Initialized
INFO - 2021-03-06 08:51:32 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:51:32 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:51:32 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:51:32 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:51:32 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:51:32 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:51:32 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:51:32 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:51:32 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:51:32 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:51:32 --> Final output sent to browser
DEBUG - 2021-03-06 08:51:32 --> Total execution time: 0.0184
INFO - 2021-03-06 08:51:38 --> Config Class Initialized
INFO - 2021-03-06 08:51:38 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:51:38 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:51:38 --> Utf8 Class Initialized
INFO - 2021-03-06 08:51:38 --> URI Class Initialized
INFO - 2021-03-06 08:51:38 --> Router Class Initialized
INFO - 2021-03-06 08:51:38 --> Output Class Initialized
INFO - 2021-03-06 08:51:38 --> Security Class Initialized
DEBUG - 2021-03-06 08:51:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:51:38 --> Input Class Initialized
INFO - 2021-03-06 08:51:38 --> Language Class Initialized
INFO - 2021-03-06 08:51:38 --> Loader Class Initialized
INFO - 2021-03-06 08:51:38 --> Helper loaded: url_helper
INFO - 2021-03-06 08:51:38 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:51:38 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:51:38 --> Database Driver Class Initialized
INFO - 2021-03-06 08:51:38 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:51:38 --> Controller Class Initialized
DEBUG - 2021-03-06 08:51:38 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:51:38 --> Email Class Initialized
INFO - 2021-03-06 08:51:38 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:51:38 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:51:38 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:51:38 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:51:38 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:51:38 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:51:38 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:51:38 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:51:38 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:51:38 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:51:38 --> Config Class Initialized
INFO - 2021-03-06 08:51:38 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:51:38 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:51:38 --> Utf8 Class Initialized
INFO - 2021-03-06 08:51:38 --> URI Class Initialized
INFO - 2021-03-06 08:51:38 --> Router Class Initialized
INFO - 2021-03-06 08:51:38 --> Output Class Initialized
INFO - 2021-03-06 08:51:38 --> Security Class Initialized
DEBUG - 2021-03-06 08:51:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:51:38 --> Input Class Initialized
INFO - 2021-03-06 08:51:38 --> Language Class Initialized
INFO - 2021-03-06 08:51:38 --> Loader Class Initialized
INFO - 2021-03-06 08:51:38 --> Helper loaded: url_helper
INFO - 2021-03-06 08:51:38 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:51:38 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:51:38 --> Database Driver Class Initialized
ERROR - 2021-03-06 08:51:38 --> en resuliq anaul
ERROR - 2021-03-06 08:51:38 --> SELECT Mes_Liqui, Anio_Liqui, Nro_Liqui, sum(TUH) as tothon, sum(TUG) as totga, sum(TUH) + sum(TUG) as total
FROM `liquidacion_OS`
WHERE `IDNroInscripcionEfector` = '387'
AND  (`Anio_Liqui` = 2016)
GROUP BY `Anio_Liqui`, `Mes_Liqui`, `Nro_Liqui`
ORDER BY `Mes_Liqui` ASC
 LIMIT 40
INFO - 2021-03-06 08:51:38 --> Final output sent to browser
DEBUG - 2021-03-06 08:51:38 --> Total execution time: 0.1281
INFO - 2021-03-06 08:51:38 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:51:38 --> Controller Class Initialized
DEBUG - 2021-03-06 08:51:38 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:51:38 --> Email Class Initialized
INFO - 2021-03-06 08:51:38 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:51:38 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:51:38 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:51:38 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:51:38 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:51:38 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:51:38 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:51:38 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:51:38 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:51:38 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:51:38 --> Final output sent to browser
DEBUG - 2021-03-06 08:51:38 --> Total execution time: 0.1341
INFO - 2021-03-06 08:51:51 --> Config Class Initialized
INFO - 2021-03-06 08:51:51 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:51:51 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:51:51 --> Utf8 Class Initialized
INFO - 2021-03-06 08:51:51 --> URI Class Initialized
INFO - 2021-03-06 08:51:51 --> Router Class Initialized
INFO - 2021-03-06 08:51:51 --> Output Class Initialized
INFO - 2021-03-06 08:51:51 --> Security Class Initialized
DEBUG - 2021-03-06 08:51:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:51:51 --> Input Class Initialized
INFO - 2021-03-06 08:51:51 --> Language Class Initialized
INFO - 2021-03-06 08:51:51 --> Loader Class Initialized
INFO - 2021-03-06 08:51:51 --> Helper loaded: url_helper
INFO - 2021-03-06 08:51:51 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:51:51 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:51:51 --> Database Driver Class Initialized
INFO - 2021-03-06 08:51:51 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:51:51 --> Controller Class Initialized
DEBUG - 2021-03-06 08:51:51 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:51:51 --> Email Class Initialized
INFO - 2021-03-06 08:51:51 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:51:51 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:51:51 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:51:51 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:51:51 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:51:51 --> File loaded: /home/auto/public_html/application/views/resumen/resuliqanual_b4.php
INFO - 2021-03-06 08:51:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 08:51:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 08:51:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 08:51:51 --> File loaded: /home/auto/public_html/application/views/resumen/resuliqanual_js.php
INFO - 2021-03-06 08:51:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 08:51:51 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 08:51:51 --> Final output sent to browser
DEBUG - 2021-03-06 08:51:51 --> Total execution time: 0.0080
INFO - 2021-03-06 08:51:51 --> Config Class Initialized
INFO - 2021-03-06 08:51:51 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:51:51 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:51:51 --> Utf8 Class Initialized
INFO - 2021-03-06 08:51:51 --> URI Class Initialized
INFO - 2021-03-06 08:51:51 --> Router Class Initialized
INFO - 2021-03-06 08:51:51 --> Output Class Initialized
INFO - 2021-03-06 08:51:51 --> Security Class Initialized
DEBUG - 2021-03-06 08:51:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:51:51 --> Input Class Initialized
INFO - 2021-03-06 08:51:51 --> Language Class Initialized
INFO - 2021-03-06 08:51:51 --> Loader Class Initialized
INFO - 2021-03-06 08:51:51 --> Helper loaded: url_helper
INFO - 2021-03-06 08:51:51 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:51:51 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:51:51 --> Database Driver Class Initialized
INFO - 2021-03-06 08:51:51 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:51:51 --> Controller Class Initialized
DEBUG - 2021-03-06 08:51:51 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:51:51 --> Email Class Initialized
INFO - 2021-03-06 08:51:51 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:51:51 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:51:51 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:51:51 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:51:51 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:51:51 --> Final output sent to browser
DEBUG - 2021-03-06 08:51:51 --> Total execution time: 0.0063
INFO - 2021-03-06 08:51:51 --> Config Class Initialized
INFO - 2021-03-06 08:51:51 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:51:51 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:51:51 --> Utf8 Class Initialized
INFO - 2021-03-06 08:51:51 --> URI Class Initialized
INFO - 2021-03-06 08:51:51 --> Router Class Initialized
INFO - 2021-03-06 08:51:51 --> Output Class Initialized
INFO - 2021-03-06 08:51:51 --> Security Class Initialized
DEBUG - 2021-03-06 08:51:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:51:51 --> Input Class Initialized
INFO - 2021-03-06 08:51:51 --> Language Class Initialized
INFO - 2021-03-06 08:51:51 --> Loader Class Initialized
INFO - 2021-03-06 08:51:51 --> Helper loaded: url_helper
INFO - 2021-03-06 08:51:51 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:51:51 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:51:51 --> Database Driver Class Initialized
INFO - 2021-03-06 08:51:51 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:51:51 --> Controller Class Initialized
DEBUG - 2021-03-06 08:51:51 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:51:51 --> Email Class Initialized
INFO - 2021-03-06 08:51:51 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:51:51 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:51:51 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:51:51 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:51:51 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:51:51 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 08:51:51 --> en resuliq anaul
ERROR - 2021-03-06 08:51:51 --> SELECT Mes_Liqui, Anio_Liqui, Nro_Liqui, sum(TUH) as tothon, sum(TUG) as totga, sum(TUH) + sum(TUG) as total
FROM `liquidacion_OS`
WHERE `IDNroInscripcionEfector` = '387'
AND  (`Anio_Liqui` = 2021)
GROUP BY `Anio_Liqui`, `Mes_Liqui`, `Nro_Liqui`
ORDER BY `Mes_Liqui` ASC
 LIMIT 40
INFO - 2021-03-06 08:51:51 --> Final output sent to browser
DEBUG - 2021-03-06 08:51:51 --> Total execution time: 0.0064
INFO - 2021-03-06 08:51:59 --> Config Class Initialized
INFO - 2021-03-06 08:51:59 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:51:59 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:51:59 --> Utf8 Class Initialized
INFO - 2021-03-06 08:51:59 --> URI Class Initialized
INFO - 2021-03-06 08:51:59 --> Router Class Initialized
INFO - 2021-03-06 08:51:59 --> Output Class Initialized
INFO - 2021-03-06 08:51:59 --> Security Class Initialized
DEBUG - 2021-03-06 08:51:59 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:51:59 --> Input Class Initialized
INFO - 2021-03-06 08:51:59 --> Language Class Initialized
INFO - 2021-03-06 08:51:59 --> Loader Class Initialized
INFO - 2021-03-06 08:51:59 --> Helper loaded: url_helper
INFO - 2021-03-06 08:51:59 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:51:59 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:51:59 --> Database Driver Class Initialized
INFO - 2021-03-06 08:51:59 --> Config Class Initialized
INFO - 2021-03-06 08:51:59 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:51:59 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:51:59 --> Utf8 Class Initialized
INFO - 2021-03-06 08:51:59 --> URI Class Initialized
INFO - 2021-03-06 08:51:59 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:51:59 --> Router Class Initialized
INFO - 2021-03-06 08:51:59 --> Controller Class Initialized
INFO - 2021-03-06 08:51:59 --> Output Class Initialized
INFO - 2021-03-06 08:51:59 --> Security Class Initialized
DEBUG - 2021-03-06 08:51:59 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2021-03-06 08:51:59 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:51:59 --> Input Class Initialized
INFO - 2021-03-06 08:51:59 --> Email Class Initialized
INFO - 2021-03-06 08:51:59 --> Language Class Initialized
INFO - 2021-03-06 08:51:59 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:51:59 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:51:59 --> Loader Class Initialized
INFO - 2021-03-06 08:51:59 --> Helper loaded: language_helper
INFO - 2021-03-06 08:51:59 --> Helper loaded: url_helper
DEBUG - 2021-03-06 08:51:59 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:51:59 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:51:59 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:51:59 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:51:59 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:51:59 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:51:59 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:51:59 --> Database Driver Class Initialized
INFO - 2021-03-06 08:51:59 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:51:59 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 08:51:59 --> en resuliq anaul
ERROR - 2021-03-06 08:51:59 --> SELECT Mes_Liqui, Anio_Liqui, Nro_Liqui, sum(TUH) as tothon, sum(TUG) as totga, sum(TUH) + sum(TUG) as total
FROM `liquidacion_OS`
WHERE `IDNroInscripcionEfector` = '387'
AND  (`Anio_Liqui` = 2018)
GROUP BY `Anio_Liqui`, `Mes_Liqui`, `Nro_Liqui`
ORDER BY `Mes_Liqui` ASC
 LIMIT 40
INFO - 2021-03-06 08:51:59 --> Final output sent to browser
DEBUG - 2021-03-06 08:51:59 --> Total execution time: 0.0254
INFO - 2021-03-06 08:51:59 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:51:59 --> Controller Class Initialized
DEBUG - 2021-03-06 08:51:59 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:51:59 --> Email Class Initialized
INFO - 2021-03-06 08:51:59 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:51:59 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:51:59 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:51:59 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:51:59 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:51:59 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:51:59 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:51:59 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:51:59 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:51:59 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:51:59 --> Final output sent to browser
DEBUG - 2021-03-06 08:51:59 --> Total execution time: 0.0416
INFO - 2021-03-06 08:52:05 --> Config Class Initialized
INFO - 2021-03-06 08:52:05 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:52:05 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:52:05 --> Utf8 Class Initialized
INFO - 2021-03-06 08:52:05 --> URI Class Initialized
DEBUG - 2021-03-06 08:52:05 --> No URI present. Default controller set.
INFO - 2021-03-06 08:52:05 --> Router Class Initialized
INFO - 2021-03-06 08:52:05 --> Output Class Initialized
INFO - 2021-03-06 08:52:05 --> Security Class Initialized
DEBUG - 2021-03-06 08:52:05 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:52:05 --> Input Class Initialized
INFO - 2021-03-06 08:52:05 --> Language Class Initialized
INFO - 2021-03-06 08:52:05 --> Loader Class Initialized
INFO - 2021-03-06 08:52:05 --> Helper loaded: url_helper
INFO - 2021-03-06 08:52:05 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:52:05 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:52:05 --> Database Driver Class Initialized
INFO - 2021-03-06 08:52:05 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:52:05 --> Controller Class Initialized
INFO - 2021-03-06 08:52:05 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:52:05 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:52:05 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:52:05 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:52:05 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:52:05 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 08:52:05 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:52:05 --> Email Class Initialized
INFO - 2021-03-06 08:52:05 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:52:05 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:52:05 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:52:05 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:52:05 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:52:05 --> Helper loaded: form_helper
INFO - 2021-03-06 08:52:05 --> Form Validation Class Initialized
INFO - 2021-03-06 08:52:05 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 08:52:05 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:52:05 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 08:52:05 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 08:52:05 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 08:52:05 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 08:52:05 --> Final output sent to browser
DEBUG - 2021-03-06 08:52:05 --> Total execution time: 0.0070
INFO - 2021-03-06 08:52:15 --> Config Class Initialized
INFO - 2021-03-06 08:52:15 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:52:15 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:52:15 --> Utf8 Class Initialized
INFO - 2021-03-06 08:52:15 --> URI Class Initialized
INFO - 2021-03-06 08:52:15 --> Router Class Initialized
INFO - 2021-03-06 08:52:15 --> Output Class Initialized
INFO - 2021-03-06 08:52:15 --> Security Class Initialized
DEBUG - 2021-03-06 08:52:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:52:15 --> Input Class Initialized
INFO - 2021-03-06 08:52:15 --> Language Class Initialized
INFO - 2021-03-06 08:52:15 --> Loader Class Initialized
INFO - 2021-03-06 08:52:15 --> Helper loaded: url_helper
INFO - 2021-03-06 08:52:15 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:52:15 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:52:15 --> Database Driver Class Initialized
INFO - 2021-03-06 08:52:15 --> Config Class Initialized
INFO - 2021-03-06 08:52:15 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:52:15 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:52:15 --> Utf8 Class Initialized
INFO - 2021-03-06 08:52:15 --> URI Class Initialized
INFO - 2021-03-06 08:52:15 --> Router Class Initialized
INFO - 2021-03-06 08:52:15 --> Output Class Initialized
INFO - 2021-03-06 08:52:15 --> Security Class Initialized
DEBUG - 2021-03-06 08:52:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:52:15 --> Input Class Initialized
INFO - 2021-03-06 08:52:15 --> Language Class Initialized
INFO - 2021-03-06 08:52:15 --> Loader Class Initialized
INFO - 2021-03-06 08:52:15 --> Helper loaded: url_helper
INFO - 2021-03-06 08:52:15 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:52:15 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:52:15 --> Database Driver Class Initialized
INFO - 2021-03-06 08:52:15 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:52:15 --> Controller Class Initialized
DEBUG - 2021-03-06 08:52:15 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:52:15 --> Email Class Initialized
INFO - 2021-03-06 08:52:15 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:52:15 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:52:15 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:52:15 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:52:15 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:52:15 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:52:15 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:52:15 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:52:15 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:52:15 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:52:15 --> Final output sent to browser
DEBUG - 2021-03-06 08:52:15 --> Total execution time: 0.0062
INFO - 2021-03-06 08:52:15 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:52:15 --> Controller Class Initialized
DEBUG - 2021-03-06 08:52:15 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:52:15 --> Email Class Initialized
INFO - 2021-03-06 08:52:15 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:52:15 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:52:15 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:52:15 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:52:15 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:52:15 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:52:15 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:52:15 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:52:15 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:52:15 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 08:52:15 --> en resuliq anaul
ERROR - 2021-03-06 08:52:15 --> SELECT Mes_Liqui, Anio_Liqui, Nro_Liqui, sum(TUH) as tothon, sum(TUG) as totga, sum(TUH) + sum(TUG) as total
FROM `liquidacion_OS`
WHERE `IDNroInscripcionEfector` = '387'
AND  (`Anio_Liqui` = 2013)
GROUP BY `Anio_Liqui`, `Mes_Liqui`, `Nro_Liqui`
ORDER BY `Mes_Liqui` ASC
 LIMIT 40
INFO - 2021-03-06 08:52:15 --> Final output sent to browser
DEBUG - 2021-03-06 08:52:15 --> Total execution time: 0.0297
INFO - 2021-03-06 08:52:26 --> Config Class Initialized
INFO - 2021-03-06 08:52:26 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:52:26 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:52:26 --> Utf8 Class Initialized
INFO - 2021-03-06 08:52:26 --> URI Class Initialized
INFO - 2021-03-06 08:52:26 --> Router Class Initialized
INFO - 2021-03-06 08:52:26 --> Output Class Initialized
INFO - 2021-03-06 08:52:26 --> Security Class Initialized
DEBUG - 2021-03-06 08:52:26 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:52:26 --> Input Class Initialized
INFO - 2021-03-06 08:52:26 --> Language Class Initialized
INFO - 2021-03-06 08:52:26 --> Loader Class Initialized
INFO - 2021-03-06 08:52:26 --> Helper loaded: url_helper
INFO - 2021-03-06 08:52:26 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:52:26 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:52:26 --> Database Driver Class Initialized
INFO - 2021-03-06 08:52:26 --> Config Class Initialized
INFO - 2021-03-06 08:52:26 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:52:26 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:52:26 --> Utf8 Class Initialized
INFO - 2021-03-06 08:52:26 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:52:26 --> Controller Class Initialized
INFO - 2021-03-06 08:52:26 --> URI Class Initialized
INFO - 2021-03-06 08:52:26 --> Router Class Initialized
DEBUG - 2021-03-06 08:52:26 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:52:26 --> Output Class Initialized
INFO - 2021-03-06 08:52:26 --> Email Class Initialized
INFO - 2021-03-06 08:52:26 --> Security Class Initialized
INFO - 2021-03-06 08:52:26 --> Language file loaded: language/english/ion_auth_lang.php
DEBUG - 2021-03-06 08:52:26 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:52:26 --> Input Class Initialized
INFO - 2021-03-06 08:52:26 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:52:26 --> Language Class Initialized
INFO - 2021-03-06 08:52:26 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:52:26 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:52:26 --> Loader Class Initialized
INFO - 2021-03-06 08:52:26 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:52:26 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:52:26 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:52:26 --> Helper loaded: url_helper
INFO - 2021-03-06 08:52:26 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:52:26 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:52:26 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:52:26 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:52:26 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:52:26 --> Database Driver Class Initialized
ERROR - 2021-03-06 08:52:26 --> en resuliq anaul
ERROR - 2021-03-06 08:52:26 --> SELECT Mes_Liqui, Anio_Liqui, Nro_Liqui, sum(TUH) as tothon, sum(TUG) as totga, sum(TUH) + sum(TUG) as total
FROM `liquidacion_OS`
WHERE `IDNroInscripcionEfector` = '387'
AND  (`Anio_Liqui` = 2016)
GROUP BY `Anio_Liqui`, `Mes_Liqui`, `Nro_Liqui`
ORDER BY `Mes_Liqui` ASC
 LIMIT 40
INFO - 2021-03-06 08:52:26 --> Final output sent to browser
DEBUG - 2021-03-06 08:52:26 --> Total execution time: 0.0070
INFO - 2021-03-06 08:52:26 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:52:26 --> Controller Class Initialized
DEBUG - 2021-03-06 08:52:26 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:52:26 --> Email Class Initialized
INFO - 2021-03-06 08:52:26 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:52:26 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:52:26 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:52:26 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:52:26 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:52:26 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:52:26 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:52:26 --> Model "Impuestos_model" initialized
INFO - 2021-03-06 08:52:26 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 08:52:26 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:52:26 --> Final output sent to browser
DEBUG - 2021-03-06 08:52:26 --> Total execution time: 0.0153
INFO - 2021-03-06 08:52:39 --> Config Class Initialized
INFO - 2021-03-06 08:52:39 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:52:39 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:52:39 --> Utf8 Class Initialized
INFO - 2021-03-06 08:52:39 --> URI Class Initialized
INFO - 2021-03-06 08:52:39 --> Router Class Initialized
INFO - 2021-03-06 08:52:39 --> Output Class Initialized
INFO - 2021-03-06 08:52:39 --> Security Class Initialized
DEBUG - 2021-03-06 08:52:39 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:52:39 --> Input Class Initialized
INFO - 2021-03-06 08:52:39 --> Language Class Initialized
INFO - 2021-03-06 08:52:39 --> Loader Class Initialized
INFO - 2021-03-06 08:52:39 --> Helper loaded: url_helper
INFO - 2021-03-06 08:52:39 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:52:39 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:52:39 --> Database Driver Class Initialized
INFO - 2021-03-06 08:52:39 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:52:39 --> Controller Class Initialized
DEBUG - 2021-03-06 08:52:39 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:52:39 --> Email Class Initialized
INFO - 2021-03-06 08:52:39 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:52:39 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:52:39 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:52:39 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:52:39 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:52:39 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 08:52:39 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 08:52:39 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 08:52:39 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 08:52:39 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 08:52:39 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 08:52:39 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 08:52:39 --> Final output sent to browser
DEBUG - 2021-03-06 08:52:39 --> Total execution time: 0.0082
INFO - 2021-03-06 08:52:39 --> Config Class Initialized
INFO - 2021-03-06 08:52:39 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:52:39 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:52:39 --> Utf8 Class Initialized
INFO - 2021-03-06 08:52:39 --> URI Class Initialized
INFO - 2021-03-06 08:52:39 --> Router Class Initialized
INFO - 2021-03-06 08:52:39 --> Output Class Initialized
INFO - 2021-03-06 08:52:39 --> Security Class Initialized
DEBUG - 2021-03-06 08:52:39 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:52:39 --> Input Class Initialized
INFO - 2021-03-06 08:52:39 --> Language Class Initialized
INFO - 2021-03-06 08:52:39 --> Loader Class Initialized
INFO - 2021-03-06 08:52:39 --> Helper loaded: url_helper
INFO - 2021-03-06 08:52:39 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:52:39 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:52:39 --> Database Driver Class Initialized
INFO - 2021-03-06 08:52:39 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:52:39 --> Controller Class Initialized
DEBUG - 2021-03-06 08:52:39 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:52:39 --> Email Class Initialized
INFO - 2021-03-06 08:52:39 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:52:39 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:52:39 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:52:39 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:52:39 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 08:52:39 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:52:46 --> Config Class Initialized
INFO - 2021-03-06 08:52:46 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:52:46 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:52:46 --> Utf8 Class Initialized
INFO - 2021-03-06 08:52:46 --> URI Class Initialized
INFO - 2021-03-06 08:52:46 --> Router Class Initialized
INFO - 2021-03-06 08:52:46 --> Output Class Initialized
INFO - 2021-03-06 08:52:46 --> Security Class Initialized
DEBUG - 2021-03-06 08:52:46 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:52:46 --> Input Class Initialized
INFO - 2021-03-06 08:52:46 --> Language Class Initialized
INFO - 2021-03-06 08:52:46 --> Loader Class Initialized
INFO - 2021-03-06 08:52:46 --> Helper loaded: url_helper
INFO - 2021-03-06 08:52:46 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:52:46 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:52:46 --> Database Driver Class Initialized
INFO - 2021-03-06 08:52:46 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:52:46 --> Controller Class Initialized
DEBUG - 2021-03-06 08:52:46 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:52:46 --> Email Class Initialized
INFO - 2021-03-06 08:52:46 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:52:46 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:52:46 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:52:46 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:52:46 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:52:46 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:52:46 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:52:46 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:52:46 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 08:52:46 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:52:46 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 08:52:46 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:52:54 --> Config Class Initialized
INFO - 2021-03-06 08:52:54 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:52:54 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:52:54 --> Utf8 Class Initialized
INFO - 2021-03-06 08:52:54 --> URI Class Initialized
INFO - 2021-03-06 08:52:54 --> Router Class Initialized
INFO - 2021-03-06 08:52:54 --> Output Class Initialized
INFO - 2021-03-06 08:52:54 --> Security Class Initialized
DEBUG - 2021-03-06 08:52:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:52:54 --> Input Class Initialized
INFO - 2021-03-06 08:52:54 --> Language Class Initialized
INFO - 2021-03-06 08:52:54 --> Loader Class Initialized
INFO - 2021-03-06 08:52:54 --> Helper loaded: url_helper
INFO - 2021-03-06 08:52:54 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:52:54 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:52:54 --> Database Driver Class Initialized
INFO - 2021-03-06 08:52:54 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:52:54 --> Controller Class Initialized
DEBUG - 2021-03-06 08:52:54 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:52:54 --> Email Class Initialized
INFO - 2021-03-06 08:52:54 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:52:54 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:52:54 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:52:54 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:52:54 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:52:54 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:52:54 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:52:54 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:52:54 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 08:52:54 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:52:54 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 08:52:54 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:53:00 --> Config Class Initialized
INFO - 2021-03-06 08:53:00 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:53:00 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:53:00 --> Utf8 Class Initialized
INFO - 2021-03-06 08:53:00 --> URI Class Initialized
INFO - 2021-03-06 08:53:00 --> Router Class Initialized
INFO - 2021-03-06 08:53:00 --> Output Class Initialized
INFO - 2021-03-06 08:53:00 --> Security Class Initialized
DEBUG - 2021-03-06 08:53:00 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:53:00 --> Input Class Initialized
INFO - 2021-03-06 08:53:00 --> Language Class Initialized
INFO - 2021-03-06 08:53:00 --> Loader Class Initialized
INFO - 2021-03-06 08:53:00 --> Helper loaded: url_helper
INFO - 2021-03-06 08:53:00 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:53:00 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:53:00 --> Database Driver Class Initialized
INFO - 2021-03-06 08:53:00 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:53:00 --> Controller Class Initialized
DEBUG - 2021-03-06 08:53:00 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:53:00 --> Email Class Initialized
INFO - 2021-03-06 08:53:00 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:53:00 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:53:00 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:53:00 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:53:00 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:53:00 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:53:00 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:53:00 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:53:00 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 08:53:00 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:53:00 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 08:53:00 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:53:04 --> Config Class Initialized
INFO - 2021-03-06 08:53:04 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:53:04 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:53:04 --> Utf8 Class Initialized
INFO - 2021-03-06 08:53:04 --> URI Class Initialized
INFO - 2021-03-06 08:53:04 --> Router Class Initialized
INFO - 2021-03-06 08:53:04 --> Output Class Initialized
INFO - 2021-03-06 08:53:04 --> Security Class Initialized
DEBUG - 2021-03-06 08:53:04 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:53:04 --> Input Class Initialized
INFO - 2021-03-06 08:53:04 --> Language Class Initialized
INFO - 2021-03-06 08:53:04 --> Loader Class Initialized
INFO - 2021-03-06 08:53:04 --> Helper loaded: url_helper
INFO - 2021-03-06 08:53:04 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:53:04 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:53:04 --> Database Driver Class Initialized
INFO - 2021-03-06 08:53:04 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:53:04 --> Controller Class Initialized
DEBUG - 2021-03-06 08:53:04 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:53:04 --> Email Class Initialized
INFO - 2021-03-06 08:53:04 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:53:04 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:53:04 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:53:04 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:53:04 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:53:04 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:53:04 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:53:04 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:53:04 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 08:53:04 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:53:04 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 08:53:04 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:53:08 --> Config Class Initialized
INFO - 2021-03-06 08:53:08 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:53:08 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:53:08 --> Utf8 Class Initialized
INFO - 2021-03-06 08:53:08 --> URI Class Initialized
INFO - 2021-03-06 08:53:08 --> Router Class Initialized
INFO - 2021-03-06 08:53:08 --> Output Class Initialized
INFO - 2021-03-06 08:53:08 --> Security Class Initialized
DEBUG - 2021-03-06 08:53:08 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:53:08 --> Input Class Initialized
INFO - 2021-03-06 08:53:08 --> Language Class Initialized
INFO - 2021-03-06 08:53:08 --> Loader Class Initialized
INFO - 2021-03-06 08:53:08 --> Helper loaded: url_helper
INFO - 2021-03-06 08:53:08 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:53:08 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:53:08 --> Database Driver Class Initialized
INFO - 2021-03-06 08:53:08 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:53:08 --> Controller Class Initialized
DEBUG - 2021-03-06 08:53:08 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:53:08 --> Email Class Initialized
INFO - 2021-03-06 08:53:08 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:53:08 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:53:08 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:53:08 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:53:08 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:53:08 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:53:08 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:53:08 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:53:08 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 08:53:08 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:53:08 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 08:53:08 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:53:14 --> Config Class Initialized
INFO - 2021-03-06 08:53:14 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:53:14 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:53:14 --> Utf8 Class Initialized
INFO - 2021-03-06 08:53:14 --> URI Class Initialized
INFO - 2021-03-06 08:53:14 --> Router Class Initialized
INFO - 2021-03-06 08:53:14 --> Output Class Initialized
INFO - 2021-03-06 08:53:14 --> Security Class Initialized
DEBUG - 2021-03-06 08:53:14 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:53:14 --> Input Class Initialized
INFO - 2021-03-06 08:53:14 --> Language Class Initialized
INFO - 2021-03-06 08:53:14 --> Loader Class Initialized
INFO - 2021-03-06 08:53:14 --> Helper loaded: url_helper
INFO - 2021-03-06 08:53:14 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:53:14 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:53:14 --> Database Driver Class Initialized
INFO - 2021-03-06 08:53:14 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:53:14 --> Controller Class Initialized
DEBUG - 2021-03-06 08:53:14 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:53:14 --> Email Class Initialized
INFO - 2021-03-06 08:53:14 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:53:14 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:53:14 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:53:14 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:53:14 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:53:14 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:53:14 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:53:14 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:53:14 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 08:53:14 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:53:14 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 08:53:14 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:53:18 --> Config Class Initialized
INFO - 2021-03-06 08:53:18 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:53:18 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:53:18 --> Utf8 Class Initialized
INFO - 2021-03-06 08:53:18 --> URI Class Initialized
INFO - 2021-03-06 08:53:18 --> Router Class Initialized
INFO - 2021-03-06 08:53:18 --> Output Class Initialized
INFO - 2021-03-06 08:53:18 --> Security Class Initialized
DEBUG - 2021-03-06 08:53:18 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:53:18 --> Input Class Initialized
INFO - 2021-03-06 08:53:18 --> Language Class Initialized
INFO - 2021-03-06 08:53:18 --> Loader Class Initialized
INFO - 2021-03-06 08:53:18 --> Helper loaded: url_helper
INFO - 2021-03-06 08:53:18 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:53:18 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:53:18 --> Database Driver Class Initialized
INFO - 2021-03-06 08:53:18 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:53:18 --> Controller Class Initialized
DEBUG - 2021-03-06 08:53:18 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:53:18 --> Email Class Initialized
INFO - 2021-03-06 08:53:18 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:53:18 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:53:18 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:53:18 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:53:18 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:53:18 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:53:18 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:53:18 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:53:18 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 08:53:18 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:53:18 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 08:53:18 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:53:22 --> Config Class Initialized
INFO - 2021-03-06 08:53:22 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:53:22 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:53:22 --> Utf8 Class Initialized
INFO - 2021-03-06 08:53:22 --> URI Class Initialized
INFO - 2021-03-06 08:53:22 --> Router Class Initialized
INFO - 2021-03-06 08:53:22 --> Output Class Initialized
INFO - 2021-03-06 08:53:22 --> Security Class Initialized
DEBUG - 2021-03-06 08:53:22 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:53:22 --> Input Class Initialized
INFO - 2021-03-06 08:53:22 --> Language Class Initialized
INFO - 2021-03-06 08:53:22 --> Loader Class Initialized
INFO - 2021-03-06 08:53:22 --> Helper loaded: url_helper
INFO - 2021-03-06 08:53:22 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:53:22 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:53:22 --> Database Driver Class Initialized
INFO - 2021-03-06 08:53:22 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:53:22 --> Controller Class Initialized
DEBUG - 2021-03-06 08:53:22 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:53:22 --> Email Class Initialized
INFO - 2021-03-06 08:53:22 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:53:22 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:53:22 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:53:22 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:53:22 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:53:22 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:53:22 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:53:22 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:53:22 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 08:53:22 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:53:22 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 08:53:22 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:53:25 --> Config Class Initialized
INFO - 2021-03-06 08:53:25 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:53:25 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:53:25 --> Utf8 Class Initialized
INFO - 2021-03-06 08:53:25 --> URI Class Initialized
INFO - 2021-03-06 08:53:25 --> Router Class Initialized
INFO - 2021-03-06 08:53:25 --> Output Class Initialized
INFO - 2021-03-06 08:53:25 --> Security Class Initialized
DEBUG - 2021-03-06 08:53:25 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:53:25 --> Input Class Initialized
INFO - 2021-03-06 08:53:25 --> Language Class Initialized
INFO - 2021-03-06 08:53:25 --> Loader Class Initialized
INFO - 2021-03-06 08:53:25 --> Helper loaded: url_helper
INFO - 2021-03-06 08:53:25 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:53:25 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:53:25 --> Database Driver Class Initialized
INFO - 2021-03-06 08:53:25 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:53:25 --> Controller Class Initialized
DEBUG - 2021-03-06 08:53:25 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:53:25 --> Email Class Initialized
INFO - 2021-03-06 08:53:25 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:53:25 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:53:25 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:53:25 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:53:25 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:53:25 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:53:25 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:53:25 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:53:25 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 08:53:25 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:53:25 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 08:53:25 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 08:53:30 --> Config Class Initialized
INFO - 2021-03-06 08:53:30 --> Hooks Class Initialized
DEBUG - 2021-03-06 08:53:30 --> UTF-8 Support Enabled
INFO - 2021-03-06 08:53:30 --> Utf8 Class Initialized
INFO - 2021-03-06 08:53:30 --> URI Class Initialized
INFO - 2021-03-06 08:53:30 --> Router Class Initialized
INFO - 2021-03-06 08:53:30 --> Output Class Initialized
INFO - 2021-03-06 08:53:30 --> Security Class Initialized
DEBUG - 2021-03-06 08:53:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 08:53:30 --> Input Class Initialized
INFO - 2021-03-06 08:53:30 --> Language Class Initialized
INFO - 2021-03-06 08:53:30 --> Loader Class Initialized
INFO - 2021-03-06 08:53:30 --> Helper loaded: url_helper
INFO - 2021-03-06 08:53:30 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 08:53:30 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 08:53:30 --> Database Driver Class Initialized
INFO - 2021-03-06 08:53:30 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 08:53:30 --> Controller Class Initialized
DEBUG - 2021-03-06 08:53:30 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 08:53:30 --> Email Class Initialized
INFO - 2021-03-06 08:53:30 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 08:53:30 --> Helper loaded: cookie_helper
INFO - 2021-03-06 08:53:30 --> Helper loaded: language_helper
DEBUG - 2021-03-06 08:53:30 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 08:53:30 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 08:53:30 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 08:53:30 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 08:53:30 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 08:53:30 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 08:53:30 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 08:53:30 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 08:53:30 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:30:13 --> Config Class Initialized
INFO - 2021-03-06 09:30:13 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:30:13 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:30:13 --> Utf8 Class Initialized
INFO - 2021-03-06 09:30:13 --> URI Class Initialized
DEBUG - 2021-03-06 09:30:13 --> No URI present. Default controller set.
INFO - 2021-03-06 09:30:13 --> Router Class Initialized
INFO - 2021-03-06 09:30:13 --> Output Class Initialized
INFO - 2021-03-06 09:30:13 --> Security Class Initialized
DEBUG - 2021-03-06 09:30:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:30:13 --> Input Class Initialized
INFO - 2021-03-06 09:30:13 --> Language Class Initialized
INFO - 2021-03-06 09:30:13 --> Loader Class Initialized
INFO - 2021-03-06 09:30:13 --> Helper loaded: url_helper
INFO - 2021-03-06 09:30:13 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:30:13 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:30:13 --> Database Driver Class Initialized
INFO - 2021-03-06 09:30:13 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:30:13 --> Controller Class Initialized
INFO - 2021-03-06 09:30:13 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:30:13 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:30:13 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:30:13 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 09:30:13 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:30:13 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 09:30:13 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:30:13 --> Email Class Initialized
INFO - 2021-03-06 09:30:13 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:30:13 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:30:13 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:30:13 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:30:13 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:30:13 --> Helper loaded: form_helper
INFO - 2021-03-06 09:30:13 --> Form Validation Class Initialized
INFO - 2021-03-06 09:30:13 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 09:30:13 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:30:13 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 09:30:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 09:30:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 09:30:13 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 09:30:13 --> Final output sent to browser
DEBUG - 2021-03-06 09:30:13 --> Total execution time: 0.0080
INFO - 2021-03-06 09:30:53 --> Config Class Initialized
INFO - 2021-03-06 09:30:53 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:30:53 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:30:53 --> Utf8 Class Initialized
INFO - 2021-03-06 09:30:53 --> URI Class Initialized
DEBUG - 2021-03-06 09:30:53 --> No URI present. Default controller set.
INFO - 2021-03-06 09:30:53 --> Router Class Initialized
INFO - 2021-03-06 09:30:53 --> Output Class Initialized
INFO - 2021-03-06 09:30:53 --> Security Class Initialized
DEBUG - 2021-03-06 09:30:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:30:53 --> Input Class Initialized
INFO - 2021-03-06 09:30:53 --> Language Class Initialized
INFO - 2021-03-06 09:30:53 --> Loader Class Initialized
INFO - 2021-03-06 09:30:53 --> Helper loaded: url_helper
INFO - 2021-03-06 09:30:53 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:30:53 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:30:53 --> Database Driver Class Initialized
INFO - 2021-03-06 09:30:53 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:30:53 --> Controller Class Initialized
INFO - 2021-03-06 09:30:53 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:30:53 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:30:53 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:30:53 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 09:30:53 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:30:53 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 09:30:53 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:30:53 --> Email Class Initialized
INFO - 2021-03-06 09:30:53 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:30:53 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:30:53 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:30:53 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:30:53 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:30:53 --> Helper loaded: form_helper
INFO - 2021-03-06 09:30:53 --> Form Validation Class Initialized
INFO - 2021-03-06 09:30:53 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 09:30:53 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:30:53 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 09:30:53 --> Helper loaded: date_helper
INFO - 2021-03-06 09:30:53 --> Config Class Initialized
INFO - 2021-03-06 09:30:53 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:30:53 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:30:53 --> Utf8 Class Initialized
INFO - 2021-03-06 09:30:53 --> URI Class Initialized
INFO - 2021-03-06 09:30:53 --> Router Class Initialized
INFO - 2021-03-06 09:30:53 --> Output Class Initialized
INFO - 2021-03-06 09:30:53 --> Security Class Initialized
DEBUG - 2021-03-06 09:30:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:30:53 --> Input Class Initialized
INFO - 2021-03-06 09:30:53 --> Language Class Initialized
INFO - 2021-03-06 09:30:53 --> Loader Class Initialized
INFO - 2021-03-06 09:30:53 --> Helper loaded: url_helper
INFO - 2021-03-06 09:30:53 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:30:53 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:30:53 --> Database Driver Class Initialized
INFO - 2021-03-06 09:30:53 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:30:53 --> Controller Class Initialized
INFO - 2021-03-06 09:30:53 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:30:53 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:30:53 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:30:53 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 09:30:53 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:30:53 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 09:30:53 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:30:53 --> Email Class Initialized
INFO - 2021-03-06 09:30:53 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:30:53 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:30:53 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:30:53 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:30:53 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:30:53 --> Helper loaded: form_helper
INFO - 2021-03-06 09:30:53 --> Form Validation Class Initialized
INFO - 2021-03-06 09:30:53 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 09:30:53 --> matri prov
ERROR - 2021-03-06 09:30:53 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '2291'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 09:30:53 --> usu osep
ERROR - 2021-03-06 09:30:53 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '2096'
INFO - 2021-03-06 09:30:53 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 09:30:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:30:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:30:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:30:53 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 09:30:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:30:53 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:30:53 --> Final output sent to browser
DEBUG - 2021-03-06 09:30:53 --> Total execution time: 0.0114
INFO - 2021-03-06 09:31:38 --> Config Class Initialized
INFO - 2021-03-06 09:31:38 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:31:38 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:31:38 --> Utf8 Class Initialized
INFO - 2021-03-06 09:31:38 --> URI Class Initialized
DEBUG - 2021-03-06 09:31:38 --> No URI present. Default controller set.
INFO - 2021-03-06 09:31:38 --> Router Class Initialized
INFO - 2021-03-06 09:31:38 --> Output Class Initialized
INFO - 2021-03-06 09:31:38 --> Security Class Initialized
DEBUG - 2021-03-06 09:31:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:31:38 --> Input Class Initialized
INFO - 2021-03-06 09:31:38 --> Language Class Initialized
INFO - 2021-03-06 09:31:38 --> Loader Class Initialized
INFO - 2021-03-06 09:31:38 --> Helper loaded: url_helper
INFO - 2021-03-06 09:31:38 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:31:38 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:31:38 --> Database Driver Class Initialized
INFO - 2021-03-06 09:31:38 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:31:38 --> Controller Class Initialized
INFO - 2021-03-06 09:31:38 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:31:38 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:31:38 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:31:38 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 09:31:38 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:31:38 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 09:31:38 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:31:38 --> Email Class Initialized
INFO - 2021-03-06 09:31:38 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:31:38 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:31:38 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:31:38 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:31:38 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:31:38 --> Helper loaded: form_helper
INFO - 2021-03-06 09:31:38 --> Form Validation Class Initialized
INFO - 2021-03-06 09:31:38 --> Language file loaded: language/english/auth_lang.php
INFO - 2021-03-06 09:31:38 --> Config Class Initialized
INFO - 2021-03-06 09:31:38 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:31:38 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:31:38 --> Utf8 Class Initialized
INFO - 2021-03-06 09:31:38 --> URI Class Initialized
INFO - 2021-03-06 09:31:38 --> Router Class Initialized
INFO - 2021-03-06 09:31:38 --> Output Class Initialized
INFO - 2021-03-06 09:31:38 --> Security Class Initialized
DEBUG - 2021-03-06 09:31:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:31:38 --> Input Class Initialized
INFO - 2021-03-06 09:31:38 --> Language Class Initialized
INFO - 2021-03-06 09:31:38 --> Loader Class Initialized
INFO - 2021-03-06 09:31:38 --> Helper loaded: url_helper
INFO - 2021-03-06 09:31:38 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:31:38 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:31:38 --> Database Driver Class Initialized
INFO - 2021-03-06 09:31:38 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:31:38 --> Controller Class Initialized
INFO - 2021-03-06 09:31:38 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:31:38 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:31:38 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:31:38 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 09:31:38 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:31:38 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 09:31:38 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:31:38 --> Email Class Initialized
INFO - 2021-03-06 09:31:38 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:31:38 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:31:38 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:31:38 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:31:38 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:31:38 --> Helper loaded: form_helper
INFO - 2021-03-06 09:31:38 --> Form Validation Class Initialized
INFO - 2021-03-06 09:31:38 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 09:31:38 --> matri prov
ERROR - 2021-03-06 09:31:38 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '2291'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 09:31:38 --> usu osep
ERROR - 2021-03-06 09:31:38 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '2096'
INFO - 2021-03-06 09:31:38 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 09:31:38 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:31:38 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:31:38 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:31:38 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 09:31:38 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:31:38 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:31:38 --> Final output sent to browser
DEBUG - 2021-03-06 09:31:38 --> Total execution time: 0.0094
INFO - 2021-03-06 09:37:34 --> Config Class Initialized
INFO - 2021-03-06 09:37:34 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:37:34 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:37:34 --> Utf8 Class Initialized
INFO - 2021-03-06 09:37:34 --> URI Class Initialized
INFO - 2021-03-06 09:37:34 --> Router Class Initialized
INFO - 2021-03-06 09:37:34 --> Output Class Initialized
INFO - 2021-03-06 09:37:34 --> Security Class Initialized
DEBUG - 2021-03-06 09:37:34 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:37:34 --> Input Class Initialized
INFO - 2021-03-06 09:37:34 --> Language Class Initialized
INFO - 2021-03-06 09:37:34 --> Loader Class Initialized
INFO - 2021-03-06 09:37:34 --> Helper loaded: url_helper
INFO - 2021-03-06 09:37:34 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:37:34 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:37:34 --> Database Driver Class Initialized
INFO - 2021-03-06 09:37:34 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:37:34 --> Controller Class Initialized
DEBUG - 2021-03-06 09:37:34 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:37:34 --> Email Class Initialized
INFO - 2021-03-06 09:37:34 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:37:34 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:37:34 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:37:34 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:37:34 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:37:34 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:37:34 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:37:34 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:37:34 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 09:37:34 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:37:34 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 09:37:34 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:37:34 --> Config Class Initialized
INFO - 2021-03-06 09:37:34 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:37:34 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:37:34 --> Utf8 Class Initialized
INFO - 2021-03-06 09:37:34 --> URI Class Initialized
INFO - 2021-03-06 09:37:34 --> Router Class Initialized
INFO - 2021-03-06 09:37:34 --> Output Class Initialized
INFO - 2021-03-06 09:37:34 --> Security Class Initialized
DEBUG - 2021-03-06 09:37:34 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:37:34 --> Input Class Initialized
INFO - 2021-03-06 09:37:34 --> Language Class Initialized
INFO - 2021-03-06 09:37:34 --> Loader Class Initialized
INFO - 2021-03-06 09:37:34 --> Helper loaded: url_helper
INFO - 2021-03-06 09:37:34 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:37:34 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:37:34 --> Database Driver Class Initialized
INFO - 2021-03-06 09:37:34 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:37:34 --> Controller Class Initialized
INFO - 2021-03-06 09:37:34 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:37:34 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:37:34 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:37:34 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 09:37:34 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:37:34 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 09:37:34 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:37:34 --> Email Class Initialized
INFO - 2021-03-06 09:37:34 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:37:34 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:37:34 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:37:34 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:37:34 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:37:34 --> Helper loaded: form_helper
INFO - 2021-03-06 09:37:34 --> Form Validation Class Initialized
INFO - 2021-03-06 09:37:34 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 09:37:34 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:37:34 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 09:37:34 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 09:37:34 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 09:37:34 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 09:37:34 --> Final output sent to browser
DEBUG - 2021-03-06 09:37:34 --> Total execution time: 0.0074
INFO - 2021-03-06 09:49:01 --> Config Class Initialized
INFO - 2021-03-06 09:49:01 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:49:01 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:49:01 --> Utf8 Class Initialized
INFO - 2021-03-06 09:49:01 --> URI Class Initialized
INFO - 2021-03-06 09:49:01 --> Router Class Initialized
INFO - 2021-03-06 09:49:01 --> Output Class Initialized
INFO - 2021-03-06 09:49:01 --> Security Class Initialized
DEBUG - 2021-03-06 09:49:01 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:49:01 --> Input Class Initialized
INFO - 2021-03-06 09:49:01 --> Language Class Initialized
INFO - 2021-03-06 09:49:01 --> Loader Class Initialized
INFO - 2021-03-06 09:49:01 --> Helper loaded: url_helper
INFO - 2021-03-06 09:49:01 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:49:01 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:49:01 --> Database Driver Class Initialized
INFO - 2021-03-06 09:49:01 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:49:01 --> Controller Class Initialized
INFO - 2021-03-06 09:49:01 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:49:01 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:49:01 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:49:01 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 09:49:01 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:49:01 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 09:49:01 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:49:01 --> Email Class Initialized
INFO - 2021-03-06 09:49:01 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:49:01 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:49:01 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:49:01 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:49:01 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:49:01 --> Helper loaded: form_helper
INFO - 2021-03-06 09:49:01 --> Form Validation Class Initialized
INFO - 2021-03-06 09:49:01 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 09:49:01 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:49:01 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 09:49:01 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 09:49:01 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 09:49:01 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 09:49:01 --> Final output sent to browser
DEBUG - 2021-03-06 09:49:01 --> Total execution time: 0.0073
INFO - 2021-03-06 09:49:05 --> Config Class Initialized
INFO - 2021-03-06 09:49:05 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:49:05 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:49:05 --> Utf8 Class Initialized
INFO - 2021-03-06 09:49:05 --> URI Class Initialized
INFO - 2021-03-06 09:49:05 --> Router Class Initialized
INFO - 2021-03-06 09:49:05 --> Output Class Initialized
INFO - 2021-03-06 09:49:05 --> Security Class Initialized
DEBUG - 2021-03-06 09:49:05 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:49:05 --> Input Class Initialized
INFO - 2021-03-06 09:49:05 --> Language Class Initialized
INFO - 2021-03-06 09:49:05 --> Loader Class Initialized
INFO - 2021-03-06 09:49:05 --> Helper loaded: url_helper
INFO - 2021-03-06 09:49:05 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:49:05 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:49:05 --> Database Driver Class Initialized
INFO - 2021-03-06 09:49:05 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:49:05 --> Controller Class Initialized
INFO - 2021-03-06 09:49:05 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:49:05 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:49:05 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:49:05 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 09:49:05 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:49:05 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 09:49:05 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:49:05 --> Email Class Initialized
INFO - 2021-03-06 09:49:05 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:49:05 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:49:05 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:49:05 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:49:05 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:49:05 --> Helper loaded: form_helper
INFO - 2021-03-06 09:49:05 --> Form Validation Class Initialized
INFO - 2021-03-06 09:49:05 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 09:49:05 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:49:05 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 09:49:05 --> Helper loaded: date_helper
INFO - 2021-03-06 09:49:05 --> Config Class Initialized
INFO - 2021-03-06 09:49:05 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:49:05 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:49:05 --> Utf8 Class Initialized
INFO - 2021-03-06 09:49:05 --> URI Class Initialized
INFO - 2021-03-06 09:49:05 --> Router Class Initialized
INFO - 2021-03-06 09:49:05 --> Output Class Initialized
INFO - 2021-03-06 09:49:05 --> Security Class Initialized
DEBUG - 2021-03-06 09:49:05 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:49:05 --> Input Class Initialized
INFO - 2021-03-06 09:49:05 --> Language Class Initialized
INFO - 2021-03-06 09:49:05 --> Loader Class Initialized
INFO - 2021-03-06 09:49:05 --> Helper loaded: url_helper
INFO - 2021-03-06 09:49:05 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:49:05 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:49:05 --> Database Driver Class Initialized
INFO - 2021-03-06 09:49:05 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:49:05 --> Controller Class Initialized
INFO - 2021-03-06 09:49:05 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:49:05 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:49:05 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:49:05 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 09:49:05 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:49:05 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 09:49:05 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:49:05 --> Email Class Initialized
INFO - 2021-03-06 09:49:05 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:49:05 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:49:05 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:49:05 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:49:05 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:49:05 --> Helper loaded: form_helper
INFO - 2021-03-06 09:49:05 --> Form Validation Class Initialized
INFO - 2021-03-06 09:49:05 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 09:49:05 --> matri prov
ERROR - 2021-03-06 09:49:05 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '2308'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 09:49:05 --> usu osep
ERROR - 2021-03-06 09:49:05 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '2382'
INFO - 2021-03-06 09:49:05 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 09:49:05 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:49:05 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:49:05 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:49:05 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 09:49:05 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:49:05 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:49:05 --> Final output sent to browser
DEBUG - 2021-03-06 09:49:05 --> Total execution time: 0.0108
INFO - 2021-03-06 09:49:11 --> Config Class Initialized
INFO - 2021-03-06 09:49:11 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:49:11 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:49:11 --> Utf8 Class Initialized
INFO - 2021-03-06 09:49:11 --> URI Class Initialized
INFO - 2021-03-06 09:49:11 --> Router Class Initialized
INFO - 2021-03-06 09:49:11 --> Output Class Initialized
INFO - 2021-03-06 09:49:11 --> Security Class Initialized
DEBUG - 2021-03-06 09:49:11 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:49:11 --> Input Class Initialized
INFO - 2021-03-06 09:49:11 --> Language Class Initialized
INFO - 2021-03-06 09:49:11 --> Loader Class Initialized
INFO - 2021-03-06 09:49:11 --> Helper loaded: url_helper
INFO - 2021-03-06 09:49:11 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:49:11 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:49:11 --> Database Driver Class Initialized
INFO - 2021-03-06 09:49:11 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:49:11 --> Controller Class Initialized
DEBUG - 2021-03-06 09:49:11 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:49:11 --> Email Class Initialized
INFO - 2021-03-06 09:49:11 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:49:11 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:49:11 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:49:11 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:49:11 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:49:11 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:49:11 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:49:11 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:49:11 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:49:11 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:49:11 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:49:11 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:49:11 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:49:11 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:49:11 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:49:11 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:49:11 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:49:11 --> Final output sent to browser
DEBUG - 2021-03-06 09:49:11 --> Total execution time: 0.0086
INFO - 2021-03-06 09:49:12 --> Config Class Initialized
INFO - 2021-03-06 09:49:12 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:49:12 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:49:12 --> Utf8 Class Initialized
INFO - 2021-03-06 09:49:12 --> URI Class Initialized
INFO - 2021-03-06 09:49:12 --> Router Class Initialized
INFO - 2021-03-06 09:49:12 --> Output Class Initialized
INFO - 2021-03-06 09:49:12 --> Security Class Initialized
DEBUG - 2021-03-06 09:49:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:49:12 --> Input Class Initialized
INFO - 2021-03-06 09:49:12 --> Language Class Initialized
INFO - 2021-03-06 09:49:12 --> Loader Class Initialized
INFO - 2021-03-06 09:49:12 --> Helper loaded: url_helper
INFO - 2021-03-06 09:49:12 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:49:12 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:49:12 --> Database Driver Class Initialized
INFO - 2021-03-06 09:49:12 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:49:12 --> Controller Class Initialized
DEBUG - 2021-03-06 09:49:12 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:49:12 --> Email Class Initialized
INFO - 2021-03-06 09:49:12 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:49:12 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:49:12 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:49:12 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:49:12 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:49:12 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:49:12 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:49:12 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:49:12 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:49:12 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:49:23 --> Config Class Initialized
INFO - 2021-03-06 09:49:23 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:49:23 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:49:23 --> Utf8 Class Initialized
INFO - 2021-03-06 09:49:23 --> URI Class Initialized
INFO - 2021-03-06 09:49:23 --> Router Class Initialized
INFO - 2021-03-06 09:49:23 --> Output Class Initialized
INFO - 2021-03-06 09:49:23 --> Security Class Initialized
DEBUG - 2021-03-06 09:49:23 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:49:23 --> Input Class Initialized
INFO - 2021-03-06 09:49:23 --> Language Class Initialized
INFO - 2021-03-06 09:49:23 --> Loader Class Initialized
INFO - 2021-03-06 09:49:23 --> Helper loaded: url_helper
INFO - 2021-03-06 09:49:23 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:49:23 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:49:23 --> Database Driver Class Initialized
INFO - 2021-03-06 09:49:23 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:49:23 --> Controller Class Initialized
DEBUG - 2021-03-06 09:49:23 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:49:23 --> Email Class Initialized
INFO - 2021-03-06 09:49:23 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:49:23 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:49:23 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:49:23 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:49:23 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:49:23 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:49:23 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:49:23 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:49:23 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:49:23 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:49:36 --> Config Class Initialized
INFO - 2021-03-06 09:49:36 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:49:36 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:49:36 --> Utf8 Class Initialized
INFO - 2021-03-06 09:49:36 --> URI Class Initialized
INFO - 2021-03-06 09:49:36 --> Router Class Initialized
INFO - 2021-03-06 09:49:36 --> Output Class Initialized
INFO - 2021-03-06 09:49:36 --> Security Class Initialized
DEBUG - 2021-03-06 09:49:36 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:49:36 --> Input Class Initialized
INFO - 2021-03-06 09:49:36 --> Language Class Initialized
INFO - 2021-03-06 09:49:36 --> Loader Class Initialized
INFO - 2021-03-06 09:49:36 --> Helper loaded: url_helper
INFO - 2021-03-06 09:49:36 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:49:36 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:49:36 --> Database Driver Class Initialized
INFO - 2021-03-06 09:49:36 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:49:36 --> Controller Class Initialized
DEBUG - 2021-03-06 09:49:36 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:49:36 --> Email Class Initialized
INFO - 2021-03-06 09:49:36 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:49:36 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:49:36 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:49:36 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:49:36 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:49:36 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:49:36 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:49:36 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:49:36 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:49:36 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:49:36 --> resu factu
ERROR - 2021-03-06 09:49:36 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '12'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:49:36 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 09:49:36 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:49:36 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:49:36 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:49:36 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 09:49:36 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:49:36 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:49:36 --> Final output sent to browser
DEBUG - 2021-03-06 09:49:36 --> Total execution time: 0.0233
INFO - 2021-03-06 09:49:39 --> Config Class Initialized
INFO - 2021-03-06 09:49:39 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:49:39 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:49:39 --> Utf8 Class Initialized
INFO - 2021-03-06 09:49:39 --> URI Class Initialized
INFO - 2021-03-06 09:49:39 --> Router Class Initialized
INFO - 2021-03-06 09:49:39 --> Output Class Initialized
INFO - 2021-03-06 09:49:39 --> Security Class Initialized
DEBUG - 2021-03-06 09:49:39 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:49:39 --> Input Class Initialized
INFO - 2021-03-06 09:49:39 --> Language Class Initialized
INFO - 2021-03-06 09:49:39 --> Loader Class Initialized
INFO - 2021-03-06 09:49:39 --> Helper loaded: url_helper
INFO - 2021-03-06 09:49:39 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:49:39 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:49:39 --> Database Driver Class Initialized
INFO - 2021-03-06 09:49:39 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:49:39 --> Controller Class Initialized
DEBUG - 2021-03-06 09:49:39 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:49:39 --> Email Class Initialized
INFO - 2021-03-06 09:49:39 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:49:39 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:49:39 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:49:39 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:49:39 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:49:39 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:49:39 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:49:39 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:49:39 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:49:39 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:49:39 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 09:49:39 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '12'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 09:50:01 --> Config Class Initialized
INFO - 2021-03-06 09:50:01 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:50:01 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:50:01 --> Utf8 Class Initialized
INFO - 2021-03-06 09:50:01 --> URI Class Initialized
INFO - 2021-03-06 09:50:01 --> Router Class Initialized
INFO - 2021-03-06 09:50:01 --> Output Class Initialized
INFO - 2021-03-06 09:50:01 --> Security Class Initialized
DEBUG - 2021-03-06 09:50:01 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:50:01 --> Input Class Initialized
INFO - 2021-03-06 09:50:01 --> Language Class Initialized
INFO - 2021-03-06 09:50:01 --> Loader Class Initialized
INFO - 2021-03-06 09:50:01 --> Helper loaded: url_helper
INFO - 2021-03-06 09:50:01 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:50:01 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:50:01 --> Database Driver Class Initialized
INFO - 2021-03-06 09:50:01 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:50:01 --> Controller Class Initialized
DEBUG - 2021-03-06 09:50:01 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:50:01 --> Email Class Initialized
INFO - 2021-03-06 09:50:01 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:50:01 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:50:01 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:50:01 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:50:01 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:50:01 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:50:01 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:50:01 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:50:01 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:50:01 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:50:01 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:50:01 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:50:01 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:50:01 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:50:01 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:50:01 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:50:01 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:50:01 --> Final output sent to browser
DEBUG - 2021-03-06 09:50:01 --> Total execution time: 0.0118
INFO - 2021-03-06 09:50:02 --> Config Class Initialized
INFO - 2021-03-06 09:50:02 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:50:02 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:50:02 --> Utf8 Class Initialized
INFO - 2021-03-06 09:50:02 --> URI Class Initialized
INFO - 2021-03-06 09:50:02 --> Router Class Initialized
INFO - 2021-03-06 09:50:02 --> Output Class Initialized
INFO - 2021-03-06 09:50:02 --> Security Class Initialized
DEBUG - 2021-03-06 09:50:02 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:50:02 --> Input Class Initialized
INFO - 2021-03-06 09:50:02 --> Language Class Initialized
INFO - 2021-03-06 09:50:02 --> Loader Class Initialized
INFO - 2021-03-06 09:50:02 --> Helper loaded: url_helper
INFO - 2021-03-06 09:50:02 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:50:02 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:50:02 --> Database Driver Class Initialized
INFO - 2021-03-06 09:50:02 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:50:02 --> Controller Class Initialized
DEBUG - 2021-03-06 09:50:02 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:50:02 --> Email Class Initialized
INFO - 2021-03-06 09:50:02 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:50:02 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:50:02 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:50:02 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:50:02 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:50:02 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:50:02 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:50:02 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:50:02 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:50:02 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:50:13 --> Config Class Initialized
INFO - 2021-03-06 09:50:13 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:50:13 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:50:13 --> Utf8 Class Initialized
INFO - 2021-03-06 09:50:13 --> URI Class Initialized
INFO - 2021-03-06 09:50:13 --> Router Class Initialized
INFO - 2021-03-06 09:50:13 --> Output Class Initialized
INFO - 2021-03-06 09:50:13 --> Security Class Initialized
DEBUG - 2021-03-06 09:50:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:50:13 --> Input Class Initialized
INFO - 2021-03-06 09:50:13 --> Language Class Initialized
INFO - 2021-03-06 09:50:13 --> Loader Class Initialized
INFO - 2021-03-06 09:50:13 --> Helper loaded: url_helper
INFO - 2021-03-06 09:50:13 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:50:13 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:50:13 --> Database Driver Class Initialized
INFO - 2021-03-06 09:50:13 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:50:13 --> Controller Class Initialized
DEBUG - 2021-03-06 09:50:13 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:50:13 --> Email Class Initialized
INFO - 2021-03-06 09:50:13 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:50:13 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:50:13 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:50:13 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:50:13 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:50:13 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:50:13 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:50:13 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:50:13 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:50:13 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:50:13 --> resu factu
ERROR - 2021-03-06 09:50:13 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '12'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '165'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '2'
AND `IDNroInscripcionEfector` = '2671'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:50:13 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 09:50:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:50:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:50:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:50:13 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 09:50:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:50:13 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:50:13 --> Final output sent to browser
DEBUG - 2021-03-06 09:50:13 --> Total execution time: 0.0104
INFO - 2021-03-06 09:50:15 --> Config Class Initialized
INFO - 2021-03-06 09:50:15 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:50:15 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:50:15 --> Utf8 Class Initialized
INFO - 2021-03-06 09:50:15 --> URI Class Initialized
INFO - 2021-03-06 09:50:15 --> Router Class Initialized
INFO - 2021-03-06 09:50:15 --> Output Class Initialized
INFO - 2021-03-06 09:50:15 --> Security Class Initialized
DEBUG - 2021-03-06 09:50:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:50:15 --> Input Class Initialized
INFO - 2021-03-06 09:50:15 --> Language Class Initialized
INFO - 2021-03-06 09:50:15 --> Loader Class Initialized
INFO - 2021-03-06 09:50:15 --> Helper loaded: url_helper
INFO - 2021-03-06 09:50:15 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:50:15 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:50:15 --> Database Driver Class Initialized
INFO - 2021-03-06 09:50:15 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:50:15 --> Controller Class Initialized
DEBUG - 2021-03-06 09:50:15 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:50:15 --> Email Class Initialized
INFO - 2021-03-06 09:50:15 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:50:15 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:50:15 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:50:15 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:50:15 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:50:15 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:50:15 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:50:15 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:50:15 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:50:15 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:50:15 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 09:50:15 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '12'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '165'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '2'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 09:50:49 --> Config Class Initialized
INFO - 2021-03-06 09:50:49 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:50:49 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:50:49 --> Utf8 Class Initialized
INFO - 2021-03-06 09:50:49 --> URI Class Initialized
INFO - 2021-03-06 09:50:49 --> Router Class Initialized
INFO - 2021-03-06 09:50:49 --> Output Class Initialized
INFO - 2021-03-06 09:50:49 --> Security Class Initialized
DEBUG - 2021-03-06 09:50:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:50:49 --> Input Class Initialized
INFO - 2021-03-06 09:50:49 --> Language Class Initialized
INFO - 2021-03-06 09:50:49 --> Loader Class Initialized
INFO - 2021-03-06 09:50:49 --> Helper loaded: url_helper
INFO - 2021-03-06 09:50:49 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:50:49 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:50:49 --> Database Driver Class Initialized
INFO - 2021-03-06 09:50:49 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:50:49 --> Controller Class Initialized
DEBUG - 2021-03-06 09:50:49 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:50:49 --> Email Class Initialized
INFO - 2021-03-06 09:50:49 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:50:49 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:50:49 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:50:49 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:50:49 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:50:49 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:50:49 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:50:49 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:50:49 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:50:49 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:50:49 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:50:49 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:50:49 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:50:49 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:50:49 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:50:49 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:50:49 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:50:49 --> Final output sent to browser
DEBUG - 2021-03-06 09:50:49 --> Total execution time: 0.0081
INFO - 2021-03-06 09:50:49 --> Config Class Initialized
INFO - 2021-03-06 09:50:49 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:50:49 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:50:49 --> Utf8 Class Initialized
INFO - 2021-03-06 09:50:49 --> URI Class Initialized
INFO - 2021-03-06 09:50:49 --> Router Class Initialized
INFO - 2021-03-06 09:50:49 --> Output Class Initialized
INFO - 2021-03-06 09:50:49 --> Security Class Initialized
DEBUG - 2021-03-06 09:50:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:50:49 --> Input Class Initialized
INFO - 2021-03-06 09:50:49 --> Language Class Initialized
INFO - 2021-03-06 09:50:49 --> Loader Class Initialized
INFO - 2021-03-06 09:50:49 --> Helper loaded: url_helper
INFO - 2021-03-06 09:50:49 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:50:49 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:50:49 --> Database Driver Class Initialized
INFO - 2021-03-06 09:50:49 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:50:49 --> Controller Class Initialized
DEBUG - 2021-03-06 09:50:49 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:50:49 --> Email Class Initialized
INFO - 2021-03-06 09:50:49 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:50:49 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:50:49 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:50:49 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:50:49 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:50:49 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:50:49 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:50:49 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:50:49 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:50:49 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:51:55 --> Config Class Initialized
INFO - 2021-03-06 09:51:55 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:51:55 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:51:55 --> Utf8 Class Initialized
INFO - 2021-03-06 09:51:55 --> URI Class Initialized
INFO - 2021-03-06 09:51:55 --> Router Class Initialized
INFO - 2021-03-06 09:51:55 --> Output Class Initialized
INFO - 2021-03-06 09:51:55 --> Security Class Initialized
DEBUG - 2021-03-06 09:51:55 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:51:55 --> Input Class Initialized
INFO - 2021-03-06 09:51:55 --> Language Class Initialized
INFO - 2021-03-06 09:51:55 --> Loader Class Initialized
INFO - 2021-03-06 09:51:55 --> Helper loaded: url_helper
INFO - 2021-03-06 09:51:55 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:51:55 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:51:55 --> Database Driver Class Initialized
INFO - 2021-03-06 09:51:55 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:51:55 --> Controller Class Initialized
DEBUG - 2021-03-06 09:51:55 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:51:55 --> Email Class Initialized
INFO - 2021-03-06 09:51:55 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:51:55 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:51:55 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:51:55 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:51:55 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:51:55 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:51:55 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:51:55 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:51:55 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:51:55 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:51:58 --> Config Class Initialized
INFO - 2021-03-06 09:51:58 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:51:58 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:51:58 --> Utf8 Class Initialized
INFO - 2021-03-06 09:51:58 --> URI Class Initialized
INFO - 2021-03-06 09:51:58 --> Router Class Initialized
INFO - 2021-03-06 09:51:58 --> Output Class Initialized
INFO - 2021-03-06 09:51:58 --> Security Class Initialized
DEBUG - 2021-03-06 09:51:58 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:51:58 --> Input Class Initialized
INFO - 2021-03-06 09:51:58 --> Language Class Initialized
INFO - 2021-03-06 09:51:58 --> Loader Class Initialized
INFO - 2021-03-06 09:51:58 --> Helper loaded: url_helper
INFO - 2021-03-06 09:51:58 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:51:58 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:51:58 --> Database Driver Class Initialized
INFO - 2021-03-06 09:51:58 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:51:58 --> Controller Class Initialized
DEBUG - 2021-03-06 09:51:58 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:51:58 --> Email Class Initialized
INFO - 2021-03-06 09:51:58 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:51:58 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:51:58 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:51:58 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:51:58 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:51:58 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:51:58 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:51:58 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:51:58 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:51:58 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:51:58 --> resu factu
ERROR - 2021-03-06 09:51:58 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '1'
AND `Anio_Fac` = '2021'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:51:58 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 09:51:58 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:51:58 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:51:58 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:51:58 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 09:51:58 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:51:58 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:51:58 --> Final output sent to browser
DEBUG - 2021-03-06 09:51:58 --> Total execution time: 0.0109
INFO - 2021-03-06 09:52:02 --> Config Class Initialized
INFO - 2021-03-06 09:52:02 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:52:02 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:52:02 --> Utf8 Class Initialized
INFO - 2021-03-06 09:52:02 --> URI Class Initialized
INFO - 2021-03-06 09:52:02 --> Router Class Initialized
INFO - 2021-03-06 09:52:02 --> Output Class Initialized
INFO - 2021-03-06 09:52:02 --> Security Class Initialized
DEBUG - 2021-03-06 09:52:02 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:52:02 --> Input Class Initialized
INFO - 2021-03-06 09:52:02 --> Language Class Initialized
INFO - 2021-03-06 09:52:02 --> Loader Class Initialized
INFO - 2021-03-06 09:52:02 --> Helper loaded: url_helper
INFO - 2021-03-06 09:52:02 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:52:02 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:52:02 --> Database Driver Class Initialized
INFO - 2021-03-06 09:52:02 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:52:02 --> Controller Class Initialized
DEBUG - 2021-03-06 09:52:02 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:52:02 --> Email Class Initialized
INFO - 2021-03-06 09:52:02 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:52:02 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:52:02 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:52:02 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:52:02 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:52:02 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:52:02 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:52:02 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:52:02 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:52:02 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:52:02 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 09:52:02 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '1'
AND `Anio_Fac` = '2021'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 09:52:12 --> Config Class Initialized
INFO - 2021-03-06 09:52:12 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:52:12 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:52:12 --> Utf8 Class Initialized
INFO - 2021-03-06 09:52:12 --> URI Class Initialized
INFO - 2021-03-06 09:52:12 --> Router Class Initialized
INFO - 2021-03-06 09:52:12 --> Output Class Initialized
INFO - 2021-03-06 09:52:12 --> Security Class Initialized
DEBUG - 2021-03-06 09:52:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:52:12 --> Input Class Initialized
INFO - 2021-03-06 09:52:12 --> Language Class Initialized
INFO - 2021-03-06 09:52:12 --> Loader Class Initialized
INFO - 2021-03-06 09:52:12 --> Helper loaded: url_helper
INFO - 2021-03-06 09:52:12 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:52:12 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:52:12 --> Database Driver Class Initialized
INFO - 2021-03-06 09:52:12 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:52:12 --> Controller Class Initialized
DEBUG - 2021-03-06 09:52:12 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:52:12 --> Email Class Initialized
INFO - 2021-03-06 09:52:12 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:52:12 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:52:12 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:52:12 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:52:12 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:52:12 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:52:12 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:52:12 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:52:12 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:52:12 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:52:12 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:52:12 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:52:12 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:52:12 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:52:12 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:52:12 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:52:12 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:52:12 --> Final output sent to browser
DEBUG - 2021-03-06 09:52:12 --> Total execution time: 0.0081
INFO - 2021-03-06 09:52:13 --> Config Class Initialized
INFO - 2021-03-06 09:52:13 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:52:13 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:52:13 --> Utf8 Class Initialized
INFO - 2021-03-06 09:52:13 --> URI Class Initialized
INFO - 2021-03-06 09:52:13 --> Router Class Initialized
INFO - 2021-03-06 09:52:13 --> Output Class Initialized
INFO - 2021-03-06 09:52:13 --> Security Class Initialized
DEBUG - 2021-03-06 09:52:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:52:13 --> Input Class Initialized
INFO - 2021-03-06 09:52:13 --> Language Class Initialized
INFO - 2021-03-06 09:52:13 --> Loader Class Initialized
INFO - 2021-03-06 09:52:13 --> Helper loaded: url_helper
INFO - 2021-03-06 09:52:13 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:52:13 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:52:13 --> Database Driver Class Initialized
INFO - 2021-03-06 09:52:13 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:52:13 --> Controller Class Initialized
DEBUG - 2021-03-06 09:52:13 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:52:13 --> Email Class Initialized
INFO - 2021-03-06 09:52:13 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:52:13 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:52:13 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:52:13 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:52:13 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:52:13 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:52:13 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:52:13 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:52:13 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:52:13 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:52:21 --> Config Class Initialized
INFO - 2021-03-06 09:52:21 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:52:21 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:52:21 --> Utf8 Class Initialized
INFO - 2021-03-06 09:52:21 --> URI Class Initialized
INFO - 2021-03-06 09:52:21 --> Router Class Initialized
INFO - 2021-03-06 09:52:21 --> Output Class Initialized
INFO - 2021-03-06 09:52:21 --> Security Class Initialized
DEBUG - 2021-03-06 09:52:21 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:52:21 --> Input Class Initialized
INFO - 2021-03-06 09:52:21 --> Language Class Initialized
INFO - 2021-03-06 09:52:21 --> Loader Class Initialized
INFO - 2021-03-06 09:52:21 --> Helper loaded: url_helper
INFO - 2021-03-06 09:52:21 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:52:21 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:52:21 --> Database Driver Class Initialized
INFO - 2021-03-06 09:52:21 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:52:21 --> Controller Class Initialized
DEBUG - 2021-03-06 09:52:21 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:52:21 --> Email Class Initialized
INFO - 2021-03-06 09:52:21 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:52:21 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:52:21 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:52:21 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:52:21 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:52:21 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:52:21 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:52:21 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:52:21 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:52:21 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:52:31 --> Config Class Initialized
INFO - 2021-03-06 09:52:31 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:52:31 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:52:31 --> Utf8 Class Initialized
INFO - 2021-03-06 09:52:31 --> URI Class Initialized
INFO - 2021-03-06 09:52:31 --> Router Class Initialized
INFO - 2021-03-06 09:52:31 --> Output Class Initialized
INFO - 2021-03-06 09:52:31 --> Security Class Initialized
DEBUG - 2021-03-06 09:52:31 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:52:31 --> Input Class Initialized
INFO - 2021-03-06 09:52:31 --> Language Class Initialized
INFO - 2021-03-06 09:52:31 --> Loader Class Initialized
INFO - 2021-03-06 09:52:31 --> Helper loaded: url_helper
INFO - 2021-03-06 09:52:31 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:52:31 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:52:31 --> Database Driver Class Initialized
INFO - 2021-03-06 09:52:31 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:52:31 --> Controller Class Initialized
DEBUG - 2021-03-06 09:52:31 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:52:31 --> Email Class Initialized
INFO - 2021-03-06 09:52:31 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:52:31 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:52:31 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:52:31 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:52:31 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:52:31 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:52:31 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:52:31 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:52:31 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:52:31 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:52:31 --> resu factu
ERROR - 2021-03-06 09:52:31 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '10'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '42'
AND `IDNroInscripcionEfector` = '2671'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:52:31 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 09:52:31 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:52:31 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:52:31 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:52:31 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 09:52:31 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:52:31 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:52:31 --> Final output sent to browser
DEBUG - 2021-03-06 09:52:31 --> Total execution time: 0.0097
INFO - 2021-03-06 09:52:33 --> Config Class Initialized
INFO - 2021-03-06 09:52:33 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:52:33 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:52:33 --> Utf8 Class Initialized
INFO - 2021-03-06 09:52:33 --> URI Class Initialized
INFO - 2021-03-06 09:52:33 --> Router Class Initialized
INFO - 2021-03-06 09:52:33 --> Output Class Initialized
INFO - 2021-03-06 09:52:33 --> Security Class Initialized
DEBUG - 2021-03-06 09:52:33 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:52:33 --> Input Class Initialized
INFO - 2021-03-06 09:52:33 --> Language Class Initialized
INFO - 2021-03-06 09:52:33 --> Loader Class Initialized
INFO - 2021-03-06 09:52:33 --> Helper loaded: url_helper
INFO - 2021-03-06 09:52:33 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:52:33 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:52:33 --> Database Driver Class Initialized
INFO - 2021-03-06 09:52:33 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:52:33 --> Controller Class Initialized
DEBUG - 2021-03-06 09:52:33 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:52:33 --> Email Class Initialized
INFO - 2021-03-06 09:52:33 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:52:33 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:52:33 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:52:33 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:52:33 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:52:33 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:52:33 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:52:33 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:52:33 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:52:33 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:52:33 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 09:52:33 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '10'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '42'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 09:52:39 --> Config Class Initialized
INFO - 2021-03-06 09:52:39 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:52:39 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:52:39 --> Utf8 Class Initialized
INFO - 2021-03-06 09:52:39 --> URI Class Initialized
INFO - 2021-03-06 09:52:39 --> Router Class Initialized
INFO - 2021-03-06 09:52:39 --> Output Class Initialized
INFO - 2021-03-06 09:52:39 --> Security Class Initialized
DEBUG - 2021-03-06 09:52:39 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:52:39 --> Input Class Initialized
INFO - 2021-03-06 09:52:39 --> Language Class Initialized
INFO - 2021-03-06 09:52:39 --> Loader Class Initialized
INFO - 2021-03-06 09:52:39 --> Helper loaded: url_helper
INFO - 2021-03-06 09:52:39 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:52:39 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:52:39 --> Database Driver Class Initialized
INFO - 2021-03-06 09:52:39 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:52:39 --> Controller Class Initialized
DEBUG - 2021-03-06 09:52:39 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:52:39 --> Email Class Initialized
INFO - 2021-03-06 09:52:39 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:52:39 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:52:39 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:52:39 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:52:39 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:52:39 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:52:39 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:52:39 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:52:39 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:52:39 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:52:39 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:52:39 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:52:39 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:52:39 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:52:39 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:52:39 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:52:39 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:52:39 --> Final output sent to browser
DEBUG - 2021-03-06 09:52:39 --> Total execution time: 0.0079
INFO - 2021-03-06 09:52:39 --> Config Class Initialized
INFO - 2021-03-06 09:52:39 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:52:39 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:52:39 --> Utf8 Class Initialized
INFO - 2021-03-06 09:52:39 --> URI Class Initialized
INFO - 2021-03-06 09:52:39 --> Router Class Initialized
INFO - 2021-03-06 09:52:39 --> Output Class Initialized
INFO - 2021-03-06 09:52:39 --> Security Class Initialized
DEBUG - 2021-03-06 09:52:39 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:52:39 --> Input Class Initialized
INFO - 2021-03-06 09:52:39 --> Language Class Initialized
INFO - 2021-03-06 09:52:39 --> Loader Class Initialized
INFO - 2021-03-06 09:52:39 --> Helper loaded: url_helper
INFO - 2021-03-06 09:52:39 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:52:39 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:52:39 --> Database Driver Class Initialized
INFO - 2021-03-06 09:52:39 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:52:39 --> Controller Class Initialized
DEBUG - 2021-03-06 09:52:39 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:52:39 --> Email Class Initialized
INFO - 2021-03-06 09:52:39 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:52:39 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:52:39 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:52:39 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:52:39 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:52:39 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:52:39 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:52:39 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:52:39 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:52:39 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:52:55 --> Config Class Initialized
INFO - 2021-03-06 09:52:55 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:52:55 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:52:55 --> Utf8 Class Initialized
INFO - 2021-03-06 09:52:55 --> URI Class Initialized
INFO - 2021-03-06 09:52:55 --> Router Class Initialized
INFO - 2021-03-06 09:52:55 --> Output Class Initialized
INFO - 2021-03-06 09:52:55 --> Security Class Initialized
DEBUG - 2021-03-06 09:52:55 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:52:55 --> Input Class Initialized
INFO - 2021-03-06 09:52:55 --> Language Class Initialized
INFO - 2021-03-06 09:52:55 --> Loader Class Initialized
INFO - 2021-03-06 09:52:55 --> Helper loaded: url_helper
INFO - 2021-03-06 09:52:55 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:52:55 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:52:55 --> Database Driver Class Initialized
INFO - 2021-03-06 09:52:55 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:52:55 --> Controller Class Initialized
DEBUG - 2021-03-06 09:52:55 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:52:55 --> Email Class Initialized
INFO - 2021-03-06 09:52:55 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:52:55 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:52:55 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:52:55 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:52:55 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:52:55 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:52:55 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:52:55 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:52:55 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:52:55 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:53:06 --> Config Class Initialized
INFO - 2021-03-06 09:53:06 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:53:06 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:53:06 --> Utf8 Class Initialized
INFO - 2021-03-06 09:53:06 --> URI Class Initialized
INFO - 2021-03-06 09:53:06 --> Router Class Initialized
INFO - 2021-03-06 09:53:06 --> Output Class Initialized
INFO - 2021-03-06 09:53:06 --> Security Class Initialized
DEBUG - 2021-03-06 09:53:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:53:06 --> Input Class Initialized
INFO - 2021-03-06 09:53:06 --> Language Class Initialized
INFO - 2021-03-06 09:53:06 --> Loader Class Initialized
INFO - 2021-03-06 09:53:06 --> Helper loaded: url_helper
INFO - 2021-03-06 09:53:06 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:53:06 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:53:06 --> Database Driver Class Initialized
INFO - 2021-03-06 09:53:06 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:53:06 --> Controller Class Initialized
DEBUG - 2021-03-06 09:53:06 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:53:06 --> Email Class Initialized
INFO - 2021-03-06 09:53:06 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:53:06 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:53:06 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:53:06 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:53:06 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:53:06 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:53:06 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:53:06 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:53:06 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:53:06 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:53:06 --> resu factu
ERROR - 2021-03-06 09:53:06 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '184'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:53:06 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 09:53:06 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:53:06 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:53:06 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:53:06 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 09:53:06 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:53:06 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:53:06 --> Final output sent to browser
DEBUG - 2021-03-06 09:53:06 --> Total execution time: 0.0148
INFO - 2021-03-06 09:53:08 --> Config Class Initialized
INFO - 2021-03-06 09:53:08 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:53:08 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:53:08 --> Utf8 Class Initialized
INFO - 2021-03-06 09:53:08 --> URI Class Initialized
INFO - 2021-03-06 09:53:08 --> Router Class Initialized
INFO - 2021-03-06 09:53:08 --> Output Class Initialized
INFO - 2021-03-06 09:53:08 --> Security Class Initialized
DEBUG - 2021-03-06 09:53:08 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:53:08 --> Input Class Initialized
INFO - 2021-03-06 09:53:08 --> Language Class Initialized
INFO - 2021-03-06 09:53:08 --> Loader Class Initialized
INFO - 2021-03-06 09:53:08 --> Helper loaded: url_helper
INFO - 2021-03-06 09:53:08 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:53:08 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:53:08 --> Database Driver Class Initialized
INFO - 2021-03-06 09:53:08 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:53:08 --> Controller Class Initialized
DEBUG - 2021-03-06 09:53:08 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:53:08 --> Email Class Initialized
INFO - 2021-03-06 09:53:08 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:53:08 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:53:08 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:53:08 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:53:08 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:53:08 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:53:08 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:53:08 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:53:08 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:53:08 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:53:08 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 09:53:08 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '184'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 09:53:36 --> Config Class Initialized
INFO - 2021-03-06 09:53:36 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:53:36 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:53:36 --> Utf8 Class Initialized
INFO - 2021-03-06 09:53:36 --> URI Class Initialized
INFO - 2021-03-06 09:53:36 --> Router Class Initialized
INFO - 2021-03-06 09:53:36 --> Output Class Initialized
INFO - 2021-03-06 09:53:36 --> Security Class Initialized
DEBUG - 2021-03-06 09:53:36 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:53:36 --> Input Class Initialized
INFO - 2021-03-06 09:53:36 --> Language Class Initialized
INFO - 2021-03-06 09:53:36 --> Loader Class Initialized
INFO - 2021-03-06 09:53:36 --> Helper loaded: url_helper
INFO - 2021-03-06 09:53:36 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:53:36 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:53:36 --> Database Driver Class Initialized
INFO - 2021-03-06 09:53:36 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:53:36 --> Controller Class Initialized
DEBUG - 2021-03-06 09:53:36 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:53:36 --> Email Class Initialized
INFO - 2021-03-06 09:53:36 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:53:36 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:53:36 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:53:36 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:53:36 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:53:36 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:53:36 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:53:36 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:53:36 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:53:36 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:53:36 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:53:36 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:53:36 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:53:36 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:53:36 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:53:36 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:53:36 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:53:36 --> Final output sent to browser
DEBUG - 2021-03-06 09:53:36 --> Total execution time: 0.0084
INFO - 2021-03-06 09:53:37 --> Config Class Initialized
INFO - 2021-03-06 09:53:37 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:53:37 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:53:37 --> Utf8 Class Initialized
INFO - 2021-03-06 09:53:37 --> URI Class Initialized
INFO - 2021-03-06 09:53:37 --> Router Class Initialized
INFO - 2021-03-06 09:53:37 --> Output Class Initialized
INFO - 2021-03-06 09:53:37 --> Security Class Initialized
DEBUG - 2021-03-06 09:53:37 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:53:37 --> Input Class Initialized
INFO - 2021-03-06 09:53:37 --> Language Class Initialized
INFO - 2021-03-06 09:53:37 --> Loader Class Initialized
INFO - 2021-03-06 09:53:37 --> Helper loaded: url_helper
INFO - 2021-03-06 09:53:37 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:53:37 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:53:37 --> Database Driver Class Initialized
INFO - 2021-03-06 09:53:37 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:53:37 --> Controller Class Initialized
DEBUG - 2021-03-06 09:53:37 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:53:37 --> Email Class Initialized
INFO - 2021-03-06 09:53:37 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:53:37 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:53:37 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:53:37 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:53:37 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:53:37 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:53:37 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:53:37 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:53:37 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:53:37 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:53:44 --> Config Class Initialized
INFO - 2021-03-06 09:53:44 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:53:44 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:53:44 --> Utf8 Class Initialized
INFO - 2021-03-06 09:53:44 --> URI Class Initialized
INFO - 2021-03-06 09:53:44 --> Router Class Initialized
INFO - 2021-03-06 09:53:44 --> Output Class Initialized
INFO - 2021-03-06 09:53:44 --> Security Class Initialized
DEBUG - 2021-03-06 09:53:44 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:53:44 --> Input Class Initialized
INFO - 2021-03-06 09:53:44 --> Language Class Initialized
INFO - 2021-03-06 09:53:44 --> Loader Class Initialized
INFO - 2021-03-06 09:53:44 --> Helper loaded: url_helper
INFO - 2021-03-06 09:53:44 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:53:44 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:53:44 --> Database Driver Class Initialized
INFO - 2021-03-06 09:53:44 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:53:44 --> Controller Class Initialized
DEBUG - 2021-03-06 09:53:44 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:53:44 --> Email Class Initialized
INFO - 2021-03-06 09:53:44 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:53:44 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:53:44 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:53:44 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:53:44 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:53:44 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:53:44 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:53:44 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:53:44 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:53:44 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:53:44 --> resu factu
ERROR - 2021-03-06 09:53:44 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '99'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:53:44 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 09:53:44 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:53:44 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:53:44 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:53:44 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 09:53:44 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:53:44 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:53:44 --> Final output sent to browser
DEBUG - 2021-03-06 09:53:44 --> Total execution time: 0.0095
INFO - 2021-03-06 09:53:46 --> Config Class Initialized
INFO - 2021-03-06 09:53:46 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:53:46 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:53:46 --> Utf8 Class Initialized
INFO - 2021-03-06 09:53:46 --> URI Class Initialized
INFO - 2021-03-06 09:53:46 --> Router Class Initialized
INFO - 2021-03-06 09:53:46 --> Output Class Initialized
INFO - 2021-03-06 09:53:46 --> Security Class Initialized
DEBUG - 2021-03-06 09:53:46 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:53:46 --> Input Class Initialized
INFO - 2021-03-06 09:53:46 --> Language Class Initialized
INFO - 2021-03-06 09:53:46 --> Loader Class Initialized
INFO - 2021-03-06 09:53:46 --> Helper loaded: url_helper
INFO - 2021-03-06 09:53:46 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:53:46 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:53:46 --> Database Driver Class Initialized
INFO - 2021-03-06 09:53:46 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:53:46 --> Controller Class Initialized
DEBUG - 2021-03-06 09:53:46 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:53:46 --> Email Class Initialized
INFO - 2021-03-06 09:53:46 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:53:46 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:53:46 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:53:46 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:53:46 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:53:46 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:53:46 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:53:46 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:53:46 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:53:46 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:53:46 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 09:53:46 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '99'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 09:53:54 --> Config Class Initialized
INFO - 2021-03-06 09:53:54 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:53:54 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:53:54 --> Utf8 Class Initialized
INFO - 2021-03-06 09:53:54 --> URI Class Initialized
INFO - 2021-03-06 09:53:54 --> Router Class Initialized
INFO - 2021-03-06 09:53:54 --> Output Class Initialized
INFO - 2021-03-06 09:53:54 --> Security Class Initialized
DEBUG - 2021-03-06 09:53:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:53:54 --> Input Class Initialized
INFO - 2021-03-06 09:53:54 --> Language Class Initialized
INFO - 2021-03-06 09:53:54 --> Loader Class Initialized
INFO - 2021-03-06 09:53:54 --> Helper loaded: url_helper
INFO - 2021-03-06 09:53:54 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:53:54 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:53:54 --> Database Driver Class Initialized
INFO - 2021-03-06 09:53:54 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:53:54 --> Controller Class Initialized
DEBUG - 2021-03-06 09:53:54 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:53:54 --> Email Class Initialized
INFO - 2021-03-06 09:53:54 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:53:54 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:53:54 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:53:54 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:53:54 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:53:54 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:53:54 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:53:54 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:53:54 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:53:54 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:53:54 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:53:54 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:53:54 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:53:54 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:53:54 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:53:54 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:53:54 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:53:54 --> Final output sent to browser
DEBUG - 2021-03-06 09:53:54 --> Total execution time: 0.0079
INFO - 2021-03-06 09:53:54 --> Config Class Initialized
INFO - 2021-03-06 09:53:54 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:53:54 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:53:54 --> Utf8 Class Initialized
INFO - 2021-03-06 09:53:54 --> URI Class Initialized
INFO - 2021-03-06 09:53:54 --> Router Class Initialized
INFO - 2021-03-06 09:53:54 --> Output Class Initialized
INFO - 2021-03-06 09:53:54 --> Security Class Initialized
DEBUG - 2021-03-06 09:53:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:53:54 --> Input Class Initialized
INFO - 2021-03-06 09:53:54 --> Language Class Initialized
INFO - 2021-03-06 09:53:54 --> Loader Class Initialized
INFO - 2021-03-06 09:53:54 --> Helper loaded: url_helper
INFO - 2021-03-06 09:53:54 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:53:54 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:53:54 --> Database Driver Class Initialized
INFO - 2021-03-06 09:53:54 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:53:54 --> Controller Class Initialized
DEBUG - 2021-03-06 09:53:54 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:53:54 --> Email Class Initialized
INFO - 2021-03-06 09:53:54 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:53:54 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:53:54 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:53:54 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:53:54 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:53:54 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:53:54 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:53:54 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:53:54 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:53:54 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:54:03 --> Config Class Initialized
INFO - 2021-03-06 09:54:03 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:54:03 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:54:03 --> Utf8 Class Initialized
INFO - 2021-03-06 09:54:03 --> URI Class Initialized
INFO - 2021-03-06 09:54:03 --> Router Class Initialized
INFO - 2021-03-06 09:54:03 --> Output Class Initialized
INFO - 2021-03-06 09:54:03 --> Security Class Initialized
DEBUG - 2021-03-06 09:54:03 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:54:03 --> Input Class Initialized
INFO - 2021-03-06 09:54:03 --> Language Class Initialized
INFO - 2021-03-06 09:54:03 --> Loader Class Initialized
INFO - 2021-03-06 09:54:03 --> Helper loaded: url_helper
INFO - 2021-03-06 09:54:03 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:54:03 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:54:03 --> Database Driver Class Initialized
INFO - 2021-03-06 09:54:03 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:54:03 --> Controller Class Initialized
DEBUG - 2021-03-06 09:54:03 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:54:03 --> Email Class Initialized
INFO - 2021-03-06 09:54:03 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:54:03 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:54:03 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:54:03 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:54:03 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:54:03 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:54:03 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:54:03 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:54:03 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:54:03 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:54:03 --> resu factu
ERROR - 2021-03-06 09:54:03 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:54:03 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 09:54:03 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:54:03 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:54:03 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:54:03 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 09:54:03 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:54:03 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:54:03 --> Final output sent to browser
DEBUG - 2021-03-06 09:54:03 --> Total execution time: 0.0124
INFO - 2021-03-06 09:54:05 --> Config Class Initialized
INFO - 2021-03-06 09:54:05 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:54:05 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:54:05 --> Utf8 Class Initialized
INFO - 2021-03-06 09:54:05 --> URI Class Initialized
INFO - 2021-03-06 09:54:05 --> Router Class Initialized
INFO - 2021-03-06 09:54:05 --> Output Class Initialized
INFO - 2021-03-06 09:54:05 --> Security Class Initialized
DEBUG - 2021-03-06 09:54:05 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:54:05 --> Input Class Initialized
INFO - 2021-03-06 09:54:05 --> Language Class Initialized
INFO - 2021-03-06 09:54:05 --> Loader Class Initialized
INFO - 2021-03-06 09:54:05 --> Helper loaded: url_helper
INFO - 2021-03-06 09:54:05 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:54:05 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:54:05 --> Database Driver Class Initialized
INFO - 2021-03-06 09:54:05 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:54:05 --> Controller Class Initialized
DEBUG - 2021-03-06 09:54:05 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:54:05 --> Email Class Initialized
INFO - 2021-03-06 09:54:05 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:54:05 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:54:05 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:54:05 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:54:05 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:54:05 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:54:05 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:54:05 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:54:05 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:54:05 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:54:05 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 09:54:05 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 09:54:15 --> Config Class Initialized
INFO - 2021-03-06 09:54:15 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:54:15 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:54:15 --> Utf8 Class Initialized
INFO - 2021-03-06 09:54:15 --> URI Class Initialized
INFO - 2021-03-06 09:54:15 --> Router Class Initialized
INFO - 2021-03-06 09:54:15 --> Output Class Initialized
INFO - 2021-03-06 09:54:15 --> Security Class Initialized
DEBUG - 2021-03-06 09:54:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:54:15 --> Input Class Initialized
INFO - 2021-03-06 09:54:15 --> Language Class Initialized
INFO - 2021-03-06 09:54:15 --> Loader Class Initialized
INFO - 2021-03-06 09:54:15 --> Helper loaded: url_helper
INFO - 2021-03-06 09:54:15 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:54:15 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:54:15 --> Database Driver Class Initialized
INFO - 2021-03-06 09:54:15 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:54:15 --> Controller Class Initialized
DEBUG - 2021-03-06 09:54:15 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:54:15 --> Email Class Initialized
INFO - 2021-03-06 09:54:15 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:54:15 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:54:15 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:54:15 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:54:15 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:54:15 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:54:15 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:54:15 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:54:15 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:54:15 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:54:15 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:54:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:54:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:54:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:54:15 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:54:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:54:15 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:54:15 --> Final output sent to browser
DEBUG - 2021-03-06 09:54:15 --> Total execution time: 0.0311
INFO - 2021-03-06 09:54:16 --> Config Class Initialized
INFO - 2021-03-06 09:54:16 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:54:16 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:54:16 --> Utf8 Class Initialized
INFO - 2021-03-06 09:54:16 --> URI Class Initialized
INFO - 2021-03-06 09:54:16 --> Router Class Initialized
INFO - 2021-03-06 09:54:16 --> Output Class Initialized
INFO - 2021-03-06 09:54:16 --> Security Class Initialized
DEBUG - 2021-03-06 09:54:16 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:54:16 --> Input Class Initialized
INFO - 2021-03-06 09:54:16 --> Language Class Initialized
INFO - 2021-03-06 09:54:16 --> Loader Class Initialized
INFO - 2021-03-06 09:54:16 --> Helper loaded: url_helper
INFO - 2021-03-06 09:54:16 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:54:16 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:54:16 --> Database Driver Class Initialized
INFO - 2021-03-06 09:54:16 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:54:16 --> Controller Class Initialized
DEBUG - 2021-03-06 09:54:16 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:54:16 --> Email Class Initialized
INFO - 2021-03-06 09:54:16 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:54:16 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:54:16 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:54:16 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:54:16 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:54:16 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:54:16 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:54:16 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:54:16 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:54:16 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:54:25 --> Config Class Initialized
INFO - 2021-03-06 09:54:25 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:54:25 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:54:25 --> Utf8 Class Initialized
INFO - 2021-03-06 09:54:25 --> URI Class Initialized
INFO - 2021-03-06 09:54:25 --> Router Class Initialized
INFO - 2021-03-06 09:54:25 --> Output Class Initialized
INFO - 2021-03-06 09:54:25 --> Security Class Initialized
DEBUG - 2021-03-06 09:54:25 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:54:25 --> Input Class Initialized
INFO - 2021-03-06 09:54:25 --> Language Class Initialized
INFO - 2021-03-06 09:54:25 --> Loader Class Initialized
INFO - 2021-03-06 09:54:25 --> Helper loaded: url_helper
INFO - 2021-03-06 09:54:25 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:54:25 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:54:25 --> Database Driver Class Initialized
INFO - 2021-03-06 09:54:25 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:54:25 --> Controller Class Initialized
DEBUG - 2021-03-06 09:54:25 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:54:25 --> Email Class Initialized
INFO - 2021-03-06 09:54:25 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:54:25 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:54:25 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:54:25 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:54:25 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:54:25 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:54:25 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:54:25 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:54:25 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:54:25 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:54:26 --> resu factu
ERROR - 2021-03-06 09:54:26 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '2'
AND `IDNroInscripcionEfector` = '2671'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:54:26 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 09:54:26 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:54:26 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:54:26 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:54:26 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 09:54:26 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:54:26 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:54:26 --> Final output sent to browser
DEBUG - 2021-03-06 09:54:26 --> Total execution time: 0.0097
INFO - 2021-03-06 09:54:27 --> Config Class Initialized
INFO - 2021-03-06 09:54:27 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:54:27 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:54:27 --> Utf8 Class Initialized
INFO - 2021-03-06 09:54:27 --> URI Class Initialized
INFO - 2021-03-06 09:54:27 --> Router Class Initialized
INFO - 2021-03-06 09:54:27 --> Output Class Initialized
INFO - 2021-03-06 09:54:27 --> Security Class Initialized
DEBUG - 2021-03-06 09:54:27 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:54:27 --> Input Class Initialized
INFO - 2021-03-06 09:54:27 --> Language Class Initialized
INFO - 2021-03-06 09:54:27 --> Loader Class Initialized
INFO - 2021-03-06 09:54:27 --> Helper loaded: url_helper
INFO - 2021-03-06 09:54:27 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:54:27 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:54:27 --> Database Driver Class Initialized
INFO - 2021-03-06 09:54:27 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:54:27 --> Controller Class Initialized
DEBUG - 2021-03-06 09:54:27 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:54:27 --> Email Class Initialized
INFO - 2021-03-06 09:54:27 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:54:27 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:54:27 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:54:27 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:54:27 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:54:27 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:54:27 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:54:27 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:54:27 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:54:27 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:54:27 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 09:54:27 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '2'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 09:56:08 --> Config Class Initialized
INFO - 2021-03-06 09:56:08 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:56:08 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:56:08 --> Utf8 Class Initialized
INFO - 2021-03-06 09:56:08 --> URI Class Initialized
INFO - 2021-03-06 09:56:08 --> Router Class Initialized
INFO - 2021-03-06 09:56:08 --> Output Class Initialized
INFO - 2021-03-06 09:56:08 --> Security Class Initialized
DEBUG - 2021-03-06 09:56:08 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:56:08 --> Input Class Initialized
INFO - 2021-03-06 09:56:08 --> Language Class Initialized
INFO - 2021-03-06 09:56:08 --> Loader Class Initialized
INFO - 2021-03-06 09:56:08 --> Helper loaded: url_helper
INFO - 2021-03-06 09:56:08 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:56:08 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:56:08 --> Database Driver Class Initialized
INFO - 2021-03-06 09:56:08 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:56:08 --> Controller Class Initialized
DEBUG - 2021-03-06 09:56:08 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:56:08 --> Email Class Initialized
INFO - 2021-03-06 09:56:08 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:56:08 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:56:08 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:56:08 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:56:08 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:56:08 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:56:08 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:56:08 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:56:08 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:56:08 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:56:08 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:56:08 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:56:08 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:56:08 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:56:08 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:56:08 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:56:08 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:56:08 --> Final output sent to browser
DEBUG - 2021-03-06 09:56:08 --> Total execution time: 0.0082
INFO - 2021-03-06 09:56:08 --> Config Class Initialized
INFO - 2021-03-06 09:56:08 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:56:08 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:56:08 --> Utf8 Class Initialized
INFO - 2021-03-06 09:56:08 --> URI Class Initialized
INFO - 2021-03-06 09:56:08 --> Router Class Initialized
INFO - 2021-03-06 09:56:08 --> Output Class Initialized
INFO - 2021-03-06 09:56:08 --> Security Class Initialized
DEBUG - 2021-03-06 09:56:08 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:56:08 --> Input Class Initialized
INFO - 2021-03-06 09:56:08 --> Language Class Initialized
INFO - 2021-03-06 09:56:08 --> Loader Class Initialized
INFO - 2021-03-06 09:56:08 --> Helper loaded: url_helper
INFO - 2021-03-06 09:56:08 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:56:08 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:56:08 --> Database Driver Class Initialized
INFO - 2021-03-06 09:56:08 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:56:08 --> Controller Class Initialized
DEBUG - 2021-03-06 09:56:08 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:56:08 --> Email Class Initialized
INFO - 2021-03-06 09:56:08 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:56:08 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:56:08 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:56:08 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:56:08 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:56:08 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:56:08 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:56:08 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:56:08 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:56:08 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:56:13 --> Config Class Initialized
INFO - 2021-03-06 09:56:13 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:56:13 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:56:13 --> Utf8 Class Initialized
INFO - 2021-03-06 09:56:13 --> URI Class Initialized
INFO - 2021-03-06 09:56:13 --> Router Class Initialized
INFO - 2021-03-06 09:56:13 --> Output Class Initialized
INFO - 2021-03-06 09:56:13 --> Security Class Initialized
DEBUG - 2021-03-06 09:56:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:56:13 --> Input Class Initialized
INFO - 2021-03-06 09:56:13 --> Language Class Initialized
INFO - 2021-03-06 09:56:13 --> Loader Class Initialized
INFO - 2021-03-06 09:56:13 --> Helper loaded: url_helper
INFO - 2021-03-06 09:56:13 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:56:13 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:56:13 --> Database Driver Class Initialized
INFO - 2021-03-06 09:56:13 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:56:13 --> Controller Class Initialized
DEBUG - 2021-03-06 09:56:13 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:56:13 --> Email Class Initialized
INFO - 2021-03-06 09:56:13 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:56:13 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:56:13 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:56:13 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:56:13 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:56:13 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:56:13 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:56:13 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:56:13 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:56:13 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:56:13 --> resu factu
ERROR - 2021-03-06 09:56:13 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '42'
AND `IDNroInscripcionEfector` = '2671'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:56:13 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 09:56:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:56:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:56:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:56:13 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 09:56:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:56:13 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:56:13 --> Final output sent to browser
DEBUG - 2021-03-06 09:56:13 --> Total execution time: 0.0145
INFO - 2021-03-06 09:56:15 --> Config Class Initialized
INFO - 2021-03-06 09:56:15 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:56:15 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:56:15 --> Utf8 Class Initialized
INFO - 2021-03-06 09:56:15 --> URI Class Initialized
INFO - 2021-03-06 09:56:15 --> Router Class Initialized
INFO - 2021-03-06 09:56:15 --> Output Class Initialized
INFO - 2021-03-06 09:56:15 --> Security Class Initialized
DEBUG - 2021-03-06 09:56:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:56:15 --> Input Class Initialized
INFO - 2021-03-06 09:56:15 --> Language Class Initialized
INFO - 2021-03-06 09:56:15 --> Loader Class Initialized
INFO - 2021-03-06 09:56:15 --> Helper loaded: url_helper
INFO - 2021-03-06 09:56:15 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:56:15 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:56:15 --> Database Driver Class Initialized
INFO - 2021-03-06 09:56:15 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:56:15 --> Controller Class Initialized
DEBUG - 2021-03-06 09:56:15 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:56:15 --> Email Class Initialized
INFO - 2021-03-06 09:56:15 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:56:15 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:56:15 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:56:15 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:56:15 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:56:15 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:56:15 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:56:15 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:56:15 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:56:15 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:56:15 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 09:56:15 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '42'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 09:56:51 --> Config Class Initialized
INFO - 2021-03-06 09:56:51 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:56:51 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:56:51 --> Utf8 Class Initialized
INFO - 2021-03-06 09:56:51 --> URI Class Initialized
INFO - 2021-03-06 09:56:51 --> Router Class Initialized
INFO - 2021-03-06 09:56:51 --> Output Class Initialized
INFO - 2021-03-06 09:56:51 --> Security Class Initialized
DEBUG - 2021-03-06 09:56:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:56:51 --> Input Class Initialized
INFO - 2021-03-06 09:56:51 --> Language Class Initialized
INFO - 2021-03-06 09:56:51 --> Loader Class Initialized
INFO - 2021-03-06 09:56:51 --> Helper loaded: url_helper
INFO - 2021-03-06 09:56:51 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:56:51 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:56:51 --> Database Driver Class Initialized
INFO - 2021-03-06 09:56:51 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:56:51 --> Controller Class Initialized
DEBUG - 2021-03-06 09:56:51 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:56:51 --> Email Class Initialized
INFO - 2021-03-06 09:56:51 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:56:51 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:56:51 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:56:51 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:56:51 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:56:51 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:56:51 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:56:51 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:56:51 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:56:51 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:56:51 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:56:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:56:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:56:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:56:51 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:56:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:56:51 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:56:51 --> Final output sent to browser
DEBUG - 2021-03-06 09:56:51 --> Total execution time: 0.0078
INFO - 2021-03-06 09:56:52 --> Config Class Initialized
INFO - 2021-03-06 09:56:52 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:56:52 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:56:52 --> Utf8 Class Initialized
INFO - 2021-03-06 09:56:52 --> URI Class Initialized
INFO - 2021-03-06 09:56:52 --> Router Class Initialized
INFO - 2021-03-06 09:56:52 --> Output Class Initialized
INFO - 2021-03-06 09:56:52 --> Security Class Initialized
DEBUG - 2021-03-06 09:56:52 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:56:52 --> Input Class Initialized
INFO - 2021-03-06 09:56:52 --> Language Class Initialized
INFO - 2021-03-06 09:56:52 --> Loader Class Initialized
INFO - 2021-03-06 09:56:52 --> Helper loaded: url_helper
INFO - 2021-03-06 09:56:52 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:56:52 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:56:52 --> Database Driver Class Initialized
INFO - 2021-03-06 09:56:52 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:56:52 --> Controller Class Initialized
DEBUG - 2021-03-06 09:56:52 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:56:52 --> Email Class Initialized
INFO - 2021-03-06 09:56:52 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:56:52 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:56:52 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:56:52 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:56:52 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:56:52 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:56:52 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:56:52 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:56:52 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:56:52 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:57:13 --> Config Class Initialized
INFO - 2021-03-06 09:57:13 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:57:13 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:57:13 --> Utf8 Class Initialized
INFO - 2021-03-06 09:57:13 --> URI Class Initialized
INFO - 2021-03-06 09:57:13 --> Router Class Initialized
INFO - 2021-03-06 09:57:13 --> Output Class Initialized
INFO - 2021-03-06 09:57:13 --> Security Class Initialized
DEBUG - 2021-03-06 09:57:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:57:13 --> Input Class Initialized
INFO - 2021-03-06 09:57:13 --> Language Class Initialized
INFO - 2021-03-06 09:57:13 --> Loader Class Initialized
INFO - 2021-03-06 09:57:13 --> Helper loaded: url_helper
INFO - 2021-03-06 09:57:13 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:57:13 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:57:13 --> Database Driver Class Initialized
INFO - 2021-03-06 09:57:13 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:57:13 --> Controller Class Initialized
DEBUG - 2021-03-06 09:57:13 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:57:13 --> Email Class Initialized
INFO - 2021-03-06 09:57:13 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:57:13 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:57:13 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:57:13 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:57:13 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:57:13 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:57:13 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:57:13 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:57:13 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:57:13 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:57:13 --> resu factu
ERROR - 2021-03-06 09:57:13 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:57:13 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 09:57:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:57:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:57:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:57:13 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 09:57:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:57:13 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:57:13 --> Final output sent to browser
DEBUG - 2021-03-06 09:57:13 --> Total execution time: 0.0333
INFO - 2021-03-06 09:57:16 --> Config Class Initialized
INFO - 2021-03-06 09:57:16 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:57:16 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:57:16 --> Utf8 Class Initialized
INFO - 2021-03-06 09:57:16 --> URI Class Initialized
INFO - 2021-03-06 09:57:16 --> Router Class Initialized
INFO - 2021-03-06 09:57:16 --> Output Class Initialized
INFO - 2021-03-06 09:57:16 --> Security Class Initialized
DEBUG - 2021-03-06 09:57:16 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:57:16 --> Input Class Initialized
INFO - 2021-03-06 09:57:16 --> Language Class Initialized
INFO - 2021-03-06 09:57:16 --> Loader Class Initialized
INFO - 2021-03-06 09:57:16 --> Helper loaded: url_helper
INFO - 2021-03-06 09:57:16 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:57:16 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:57:16 --> Database Driver Class Initialized
INFO - 2021-03-06 09:57:16 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:57:16 --> Controller Class Initialized
DEBUG - 2021-03-06 09:57:16 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:57:16 --> Email Class Initialized
INFO - 2021-03-06 09:57:16 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:57:16 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:57:16 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:57:16 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:57:16 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:57:16 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:57:16 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:57:16 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:57:16 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:57:16 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:57:16 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 09:57:16 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 09:57:20 --> Config Class Initialized
INFO - 2021-03-06 09:57:20 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:57:20 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:57:20 --> Utf8 Class Initialized
INFO - 2021-03-06 09:57:20 --> URI Class Initialized
INFO - 2021-03-06 09:57:20 --> Router Class Initialized
INFO - 2021-03-06 09:57:20 --> Output Class Initialized
INFO - 2021-03-06 09:57:20 --> Security Class Initialized
DEBUG - 2021-03-06 09:57:20 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:57:20 --> Input Class Initialized
INFO - 2021-03-06 09:57:20 --> Language Class Initialized
INFO - 2021-03-06 09:57:20 --> Loader Class Initialized
INFO - 2021-03-06 09:57:20 --> Helper loaded: url_helper
INFO - 2021-03-06 09:57:20 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:57:20 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:57:20 --> Database Driver Class Initialized
INFO - 2021-03-06 09:57:20 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:57:20 --> Controller Class Initialized
DEBUG - 2021-03-06 09:57:20 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:57:20 --> Email Class Initialized
INFO - 2021-03-06 09:57:20 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:57:20 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:57:20 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:57:20 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:57:20 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:57:20 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:57:20 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:57:20 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:57:20 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:57:20 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:57:20 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:57:20 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:57:20 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:57:20 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:57:20 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:57:20 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:57:20 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:57:20 --> Final output sent to browser
DEBUG - 2021-03-06 09:57:20 --> Total execution time: 0.0086
INFO - 2021-03-06 09:57:20 --> Config Class Initialized
INFO - 2021-03-06 09:57:20 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:57:20 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:57:20 --> Utf8 Class Initialized
INFO - 2021-03-06 09:57:20 --> URI Class Initialized
INFO - 2021-03-06 09:57:20 --> Router Class Initialized
INFO - 2021-03-06 09:57:20 --> Output Class Initialized
INFO - 2021-03-06 09:57:20 --> Security Class Initialized
DEBUG - 2021-03-06 09:57:20 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:57:20 --> Input Class Initialized
INFO - 2021-03-06 09:57:20 --> Language Class Initialized
INFO - 2021-03-06 09:57:20 --> Loader Class Initialized
INFO - 2021-03-06 09:57:20 --> Helper loaded: url_helper
INFO - 2021-03-06 09:57:20 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:57:20 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:57:20 --> Database Driver Class Initialized
INFO - 2021-03-06 09:57:20 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:57:20 --> Controller Class Initialized
DEBUG - 2021-03-06 09:57:20 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:57:20 --> Email Class Initialized
INFO - 2021-03-06 09:57:20 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:57:20 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:57:20 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:57:20 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:57:20 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:57:20 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:57:20 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:57:20 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:57:20 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:57:20 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:57:24 --> Config Class Initialized
INFO - 2021-03-06 09:57:24 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:57:24 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:57:24 --> Utf8 Class Initialized
INFO - 2021-03-06 09:57:24 --> URI Class Initialized
INFO - 2021-03-06 09:57:24 --> Router Class Initialized
INFO - 2021-03-06 09:57:24 --> Output Class Initialized
INFO - 2021-03-06 09:57:24 --> Security Class Initialized
DEBUG - 2021-03-06 09:57:24 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:57:24 --> Input Class Initialized
INFO - 2021-03-06 09:57:24 --> Language Class Initialized
INFO - 2021-03-06 09:57:24 --> Loader Class Initialized
INFO - 2021-03-06 09:57:24 --> Helper loaded: url_helper
INFO - 2021-03-06 09:57:24 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:57:24 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:57:24 --> Database Driver Class Initialized
INFO - 2021-03-06 09:57:24 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:57:24 --> Controller Class Initialized
DEBUG - 2021-03-06 09:57:24 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:57:24 --> Email Class Initialized
INFO - 2021-03-06 09:57:24 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:57:24 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:57:24 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:57:24 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:57:24 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:57:24 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:57:24 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:57:24 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:57:24 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:57:24 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:57:24 --> resu factu
ERROR - 2021-03-06 09:57:24 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '184'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:57:24 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 09:57:24 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:57:24 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:57:24 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:57:24 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 09:57:24 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:57:24 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:57:24 --> Final output sent to browser
DEBUG - 2021-03-06 09:57:24 --> Total execution time: 0.0087
INFO - 2021-03-06 09:57:26 --> Config Class Initialized
INFO - 2021-03-06 09:57:26 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:57:26 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:57:26 --> Utf8 Class Initialized
INFO - 2021-03-06 09:57:26 --> URI Class Initialized
INFO - 2021-03-06 09:57:26 --> Router Class Initialized
INFO - 2021-03-06 09:57:26 --> Output Class Initialized
INFO - 2021-03-06 09:57:26 --> Security Class Initialized
DEBUG - 2021-03-06 09:57:26 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:57:26 --> Input Class Initialized
INFO - 2021-03-06 09:57:26 --> Language Class Initialized
INFO - 2021-03-06 09:57:26 --> Loader Class Initialized
INFO - 2021-03-06 09:57:26 --> Helper loaded: url_helper
INFO - 2021-03-06 09:57:26 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:57:26 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:57:26 --> Database Driver Class Initialized
INFO - 2021-03-06 09:57:26 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:57:26 --> Controller Class Initialized
DEBUG - 2021-03-06 09:57:26 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:57:26 --> Email Class Initialized
INFO - 2021-03-06 09:57:26 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:57:26 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:57:26 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:57:26 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:57:26 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:57:26 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:57:26 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:57:26 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:57:26 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:57:26 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:57:26 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 09:57:26 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '184'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 09:57:37 --> Config Class Initialized
INFO - 2021-03-06 09:57:37 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:57:37 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:57:37 --> Utf8 Class Initialized
INFO - 2021-03-06 09:57:37 --> URI Class Initialized
INFO - 2021-03-06 09:57:37 --> Router Class Initialized
INFO - 2021-03-06 09:57:37 --> Output Class Initialized
INFO - 2021-03-06 09:57:37 --> Security Class Initialized
DEBUG - 2021-03-06 09:57:37 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:57:37 --> Input Class Initialized
INFO - 2021-03-06 09:57:37 --> Language Class Initialized
INFO - 2021-03-06 09:57:37 --> Loader Class Initialized
INFO - 2021-03-06 09:57:37 --> Helper loaded: url_helper
INFO - 2021-03-06 09:57:37 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:57:37 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:57:37 --> Database Driver Class Initialized
INFO - 2021-03-06 09:57:37 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:57:37 --> Controller Class Initialized
DEBUG - 2021-03-06 09:57:37 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:57:37 --> Email Class Initialized
INFO - 2021-03-06 09:57:37 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:57:37 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:57:37 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:57:37 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:57:37 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:57:37 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:57:37 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:57:37 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:57:37 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:57:37 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:57:37 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:57:37 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:57:37 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:57:37 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:57:37 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:57:37 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:57:37 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:57:37 --> Final output sent to browser
DEBUG - 2021-03-06 09:57:37 --> Total execution time: 0.0083
INFO - 2021-03-06 09:57:38 --> Config Class Initialized
INFO - 2021-03-06 09:57:38 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:57:38 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:57:38 --> Utf8 Class Initialized
INFO - 2021-03-06 09:57:38 --> URI Class Initialized
INFO - 2021-03-06 09:57:38 --> Router Class Initialized
INFO - 2021-03-06 09:57:38 --> Output Class Initialized
INFO - 2021-03-06 09:57:38 --> Security Class Initialized
DEBUG - 2021-03-06 09:57:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:57:38 --> Input Class Initialized
INFO - 2021-03-06 09:57:38 --> Language Class Initialized
INFO - 2021-03-06 09:57:38 --> Loader Class Initialized
INFO - 2021-03-06 09:57:38 --> Helper loaded: url_helper
INFO - 2021-03-06 09:57:38 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:57:38 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:57:38 --> Database Driver Class Initialized
INFO - 2021-03-06 09:57:38 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:57:38 --> Controller Class Initialized
DEBUG - 2021-03-06 09:57:38 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:57:38 --> Email Class Initialized
INFO - 2021-03-06 09:57:38 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:57:38 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:57:38 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:57:38 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:57:38 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:57:38 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:57:38 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:57:38 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:57:38 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:57:38 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:57:48 --> Config Class Initialized
INFO - 2021-03-06 09:57:48 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:57:48 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:57:48 --> Utf8 Class Initialized
INFO - 2021-03-06 09:57:48 --> URI Class Initialized
INFO - 2021-03-06 09:57:48 --> Router Class Initialized
INFO - 2021-03-06 09:57:48 --> Output Class Initialized
INFO - 2021-03-06 09:57:48 --> Security Class Initialized
DEBUG - 2021-03-06 09:57:48 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:57:48 --> Input Class Initialized
INFO - 2021-03-06 09:57:48 --> Language Class Initialized
INFO - 2021-03-06 09:57:48 --> Loader Class Initialized
INFO - 2021-03-06 09:57:48 --> Helper loaded: url_helper
INFO - 2021-03-06 09:57:48 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:57:48 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:57:48 --> Database Driver Class Initialized
INFO - 2021-03-06 09:57:48 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:57:48 --> Controller Class Initialized
DEBUG - 2021-03-06 09:57:48 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:57:48 --> Email Class Initialized
INFO - 2021-03-06 09:57:48 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:57:48 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:57:48 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:57:48 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:57:48 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:57:48 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:57:48 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:57:48 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:57:48 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:57:48 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:57:54 --> Config Class Initialized
INFO - 2021-03-06 09:57:54 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:57:54 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:57:54 --> Utf8 Class Initialized
INFO - 2021-03-06 09:57:54 --> URI Class Initialized
INFO - 2021-03-06 09:57:54 --> Router Class Initialized
INFO - 2021-03-06 09:57:54 --> Output Class Initialized
INFO - 2021-03-06 09:57:54 --> Security Class Initialized
DEBUG - 2021-03-06 09:57:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:57:54 --> Input Class Initialized
INFO - 2021-03-06 09:57:54 --> Language Class Initialized
INFO - 2021-03-06 09:57:54 --> Loader Class Initialized
INFO - 2021-03-06 09:57:54 --> Helper loaded: url_helper
INFO - 2021-03-06 09:57:54 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:57:54 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:57:54 --> Database Driver Class Initialized
INFO - 2021-03-06 09:57:55 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:57:55 --> Controller Class Initialized
DEBUG - 2021-03-06 09:57:55 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:57:55 --> Email Class Initialized
INFO - 2021-03-06 09:57:55 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:57:55 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:57:55 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:57:55 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:57:55 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:57:55 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:57:55 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:57:55 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:57:55 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:57:55 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:57:55 --> resu factu
ERROR - 2021-03-06 09:57:55 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '12'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '165'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '2'
AND `IDNroInscripcionEfector` = '2671'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:57:55 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 09:57:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:57:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:57:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:57:55 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 09:57:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:57:55 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:57:55 --> Final output sent to browser
DEBUG - 2021-03-06 09:57:55 --> Total execution time: 0.0092
INFO - 2021-03-06 09:57:57 --> Config Class Initialized
INFO - 2021-03-06 09:57:57 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:57:57 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:57:57 --> Utf8 Class Initialized
INFO - 2021-03-06 09:57:57 --> URI Class Initialized
INFO - 2021-03-06 09:57:57 --> Router Class Initialized
INFO - 2021-03-06 09:57:57 --> Output Class Initialized
INFO - 2021-03-06 09:57:57 --> Security Class Initialized
DEBUG - 2021-03-06 09:57:57 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:57:57 --> Input Class Initialized
INFO - 2021-03-06 09:57:57 --> Language Class Initialized
INFO - 2021-03-06 09:57:57 --> Loader Class Initialized
INFO - 2021-03-06 09:57:57 --> Helper loaded: url_helper
INFO - 2021-03-06 09:57:57 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:57:57 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:57:57 --> Database Driver Class Initialized
INFO - 2021-03-06 09:57:57 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:57:57 --> Controller Class Initialized
DEBUG - 2021-03-06 09:57:57 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:57:57 --> Email Class Initialized
INFO - 2021-03-06 09:57:57 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:57:57 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:57:57 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:57:57 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:57:57 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:57:57 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:57:57 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:57:57 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:57:57 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:57:57 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:57:57 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 09:57:57 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '12'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '165'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '2'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 09:58:00 --> Config Class Initialized
INFO - 2021-03-06 09:58:00 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:00 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:00 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:00 --> URI Class Initialized
INFO - 2021-03-06 09:58:00 --> Router Class Initialized
INFO - 2021-03-06 09:58:00 --> Output Class Initialized
INFO - 2021-03-06 09:58:00 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:00 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:00 --> Input Class Initialized
INFO - 2021-03-06 09:58:00 --> Language Class Initialized
INFO - 2021-03-06 09:58:00 --> Loader Class Initialized
INFO - 2021-03-06 09:58:00 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:00 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:00 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:00 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:00 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:00 --> Controller Class Initialized
DEBUG - 2021-03-06 09:58:00 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:00 --> Email Class Initialized
INFO - 2021-03-06 09:58:00 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:00 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:00 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:00 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:00 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:00 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:00 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:00 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:58:00 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:58:00 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:58:00 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:58:00 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:58:00 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:58:00 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:58:00 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:58:00 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:58:00 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:58:00 --> Final output sent to browser
DEBUG - 2021-03-06 09:58:00 --> Total execution time: 0.0082
INFO - 2021-03-06 09:58:00 --> Config Class Initialized
INFO - 2021-03-06 09:58:00 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:00 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:00 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:00 --> URI Class Initialized
INFO - 2021-03-06 09:58:00 --> Router Class Initialized
INFO - 2021-03-06 09:58:00 --> Output Class Initialized
INFO - 2021-03-06 09:58:00 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:00 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:00 --> Input Class Initialized
INFO - 2021-03-06 09:58:00 --> Language Class Initialized
INFO - 2021-03-06 09:58:00 --> Loader Class Initialized
INFO - 2021-03-06 09:58:00 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:00 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:00 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:00 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:00 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:00 --> Controller Class Initialized
DEBUG - 2021-03-06 09:58:00 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:00 --> Email Class Initialized
INFO - 2021-03-06 09:58:00 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:00 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:00 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:00 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:00 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:00 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:00 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:00 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:58:00 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:58:00 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:58:09 --> Config Class Initialized
INFO - 2021-03-06 09:58:09 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:09 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:09 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:09 --> URI Class Initialized
INFO - 2021-03-06 09:58:09 --> Router Class Initialized
INFO - 2021-03-06 09:58:09 --> Output Class Initialized
INFO - 2021-03-06 09:58:09 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:09 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:09 --> Input Class Initialized
INFO - 2021-03-06 09:58:09 --> Language Class Initialized
INFO - 2021-03-06 09:58:09 --> Loader Class Initialized
INFO - 2021-03-06 09:58:09 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:09 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:09 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:09 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:09 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:09 --> Controller Class Initialized
DEBUG - 2021-03-06 09:58:09 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:09 --> Email Class Initialized
INFO - 2021-03-06 09:58:09 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:09 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:09 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:09 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:09 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:09 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:09 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:09 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:58:09 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:58:09 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:58:11 --> Config Class Initialized
INFO - 2021-03-06 09:58:11 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:11 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:11 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:11 --> URI Class Initialized
INFO - 2021-03-06 09:58:11 --> Router Class Initialized
INFO - 2021-03-06 09:58:11 --> Output Class Initialized
INFO - 2021-03-06 09:58:11 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:11 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:11 --> Input Class Initialized
INFO - 2021-03-06 09:58:11 --> Language Class Initialized
INFO - 2021-03-06 09:58:11 --> Loader Class Initialized
INFO - 2021-03-06 09:58:11 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:11 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:11 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:11 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:11 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:11 --> Controller Class Initialized
DEBUG - 2021-03-06 09:58:11 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:11 --> Email Class Initialized
INFO - 2021-03-06 09:58:11 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:11 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:11 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:11 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:11 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:11 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:11 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:11 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:58:11 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:58:11 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:58:11 --> resu factu
ERROR - 2021-03-06 09:58:11 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '1'
AND `Anio_Fac` = '2021'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:58:11 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 09:58:11 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:58:11 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:58:11 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:58:11 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 09:58:11 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:58:11 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:58:11 --> Final output sent to browser
DEBUG - 2021-03-06 09:58:11 --> Total execution time: 0.0089
INFO - 2021-03-06 09:58:13 --> Config Class Initialized
INFO - 2021-03-06 09:58:13 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:13 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:13 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:13 --> URI Class Initialized
INFO - 2021-03-06 09:58:13 --> Router Class Initialized
INFO - 2021-03-06 09:58:13 --> Output Class Initialized
INFO - 2021-03-06 09:58:13 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:13 --> Input Class Initialized
INFO - 2021-03-06 09:58:13 --> Language Class Initialized
INFO - 2021-03-06 09:58:13 --> Loader Class Initialized
INFO - 2021-03-06 09:58:13 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:13 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:13 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:13 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:13 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:13 --> Controller Class Initialized
DEBUG - 2021-03-06 09:58:13 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:13 --> Email Class Initialized
INFO - 2021-03-06 09:58:13 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:13 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:13 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:13 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:13 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:13 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:13 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:13 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:58:13 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:58:13 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:58:13 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 09:58:13 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '1'
AND `Anio_Fac` = '2021'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 09:58:17 --> Config Class Initialized
INFO - 2021-03-06 09:58:17 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:17 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:17 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:17 --> URI Class Initialized
INFO - 2021-03-06 09:58:17 --> Router Class Initialized
INFO - 2021-03-06 09:58:17 --> Output Class Initialized
INFO - 2021-03-06 09:58:17 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:17 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:17 --> Input Class Initialized
INFO - 2021-03-06 09:58:17 --> Language Class Initialized
INFO - 2021-03-06 09:58:17 --> Loader Class Initialized
INFO - 2021-03-06 09:58:17 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:17 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:17 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:17 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:17 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:17 --> Controller Class Initialized
DEBUG - 2021-03-06 09:58:17 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:17 --> Email Class Initialized
INFO - 2021-03-06 09:58:17 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:17 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:17 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:17 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:17 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:17 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:17 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:17 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:58:17 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:58:17 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:58:17 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 09:58:17 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:58:17 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:58:17 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:58:17 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 09:58:17 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:58:17 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:58:17 --> Final output sent to browser
DEBUG - 2021-03-06 09:58:17 --> Total execution time: 0.0082
INFO - 2021-03-06 09:58:18 --> Config Class Initialized
INFO - 2021-03-06 09:58:18 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:18 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:18 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:18 --> URI Class Initialized
INFO - 2021-03-06 09:58:18 --> Router Class Initialized
INFO - 2021-03-06 09:58:18 --> Output Class Initialized
INFO - 2021-03-06 09:58:18 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:18 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:18 --> Input Class Initialized
INFO - 2021-03-06 09:58:18 --> Language Class Initialized
INFO - 2021-03-06 09:58:18 --> Loader Class Initialized
INFO - 2021-03-06 09:58:18 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:18 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:18 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:18 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:18 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:18 --> Controller Class Initialized
DEBUG - 2021-03-06 09:58:18 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:18 --> Email Class Initialized
INFO - 2021-03-06 09:58:18 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:18 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:18 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:18 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:18 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:18 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:18 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:18 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:58:18 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:58:18 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:58:19 --> Config Class Initialized
INFO - 2021-03-06 09:58:19 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:19 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:19 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:19 --> URI Class Initialized
INFO - 2021-03-06 09:58:19 --> Router Class Initialized
INFO - 2021-03-06 09:58:19 --> Output Class Initialized
INFO - 2021-03-06 09:58:19 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:19 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:19 --> Input Class Initialized
INFO - 2021-03-06 09:58:19 --> Language Class Initialized
INFO - 2021-03-06 09:58:19 --> Loader Class Initialized
INFO - 2021-03-06 09:58:19 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:19 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:19 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:19 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:19 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:19 --> Controller Class Initialized
INFO - 2021-03-06 09:58:19 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:19 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:19 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:58:19 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 09:58:19 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:58:19 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 09:58:19 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:19 --> Email Class Initialized
INFO - 2021-03-06 09:58:19 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:19 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:19 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:19 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:19 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:19 --> Helper loaded: form_helper
INFO - 2021-03-06 09:58:19 --> Form Validation Class Initialized
INFO - 2021-03-06 09:58:19 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 09:58:19 --> matri prov
ERROR - 2021-03-06 09:58:19 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '2308'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 09:58:19 --> usu osep
ERROR - 2021-03-06 09:58:19 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '2382'
INFO - 2021-03-06 09:58:19 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 09:58:19 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:58:19 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:58:19 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:58:19 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 09:58:19 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:58:19 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:58:19 --> Final output sent to browser
DEBUG - 2021-03-06 09:58:19 --> Total execution time: 0.0092
INFO - 2021-03-06 09:58:21 --> Config Class Initialized
INFO - 2021-03-06 09:58:21 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:21 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:21 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:21 --> URI Class Initialized
INFO - 2021-03-06 09:58:21 --> Router Class Initialized
INFO - 2021-03-06 09:58:21 --> Output Class Initialized
INFO - 2021-03-06 09:58:21 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:21 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:21 --> Input Class Initialized
INFO - 2021-03-06 09:58:21 --> Language Class Initialized
INFO - 2021-03-06 09:58:21 --> Loader Class Initialized
INFO - 2021-03-06 09:58:21 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:21 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:21 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:21 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:21 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:21 --> Controller Class Initialized
DEBUG - 2021-03-06 09:58:21 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:21 --> Email Class Initialized
INFO - 2021-03-06 09:58:21 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:21 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:21 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:21 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:21 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:21 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:21 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:21 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:58:21 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 09:58:21 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:58:21 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 09:58:21 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:58:21 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 09:58:21 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:58:21 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:58:21 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:58:21 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 09:58:21 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:58:21 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:58:21 --> Final output sent to browser
DEBUG - 2021-03-06 09:58:21 --> Total execution time: 0.0086
INFO - 2021-03-06 09:58:22 --> Config Class Initialized
INFO - 2021-03-06 09:58:22 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:22 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:22 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:22 --> URI Class Initialized
INFO - 2021-03-06 09:58:22 --> Router Class Initialized
INFO - 2021-03-06 09:58:22 --> Output Class Initialized
INFO - 2021-03-06 09:58:22 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:22 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:22 --> Input Class Initialized
INFO - 2021-03-06 09:58:22 --> Language Class Initialized
INFO - 2021-03-06 09:58:22 --> Loader Class Initialized
INFO - 2021-03-06 09:58:22 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:22 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:22 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:22 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:22 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:22 --> Controller Class Initialized
DEBUG - 2021-03-06 09:58:22 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:22 --> Email Class Initialized
INFO - 2021-03-06 09:58:22 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:22 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:22 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:22 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:22 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:22 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:22 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:22 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:58:22 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 09:58:22 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:58:22 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 09:58:22 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:58:27 --> Config Class Initialized
INFO - 2021-03-06 09:58:27 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:27 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:27 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:27 --> URI Class Initialized
INFO - 2021-03-06 09:58:27 --> Router Class Initialized
INFO - 2021-03-06 09:58:27 --> Output Class Initialized
INFO - 2021-03-06 09:58:27 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:27 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:27 --> Input Class Initialized
INFO - 2021-03-06 09:58:27 --> Language Class Initialized
INFO - 2021-03-06 09:58:27 --> Loader Class Initialized
INFO - 2021-03-06 09:58:27 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:27 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:27 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:27 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:27 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:27 --> Controller Class Initialized
DEBUG - 2021-03-06 09:58:27 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:27 --> Email Class Initialized
INFO - 2021-03-06 09:58:27 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:27 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:27 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:27 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:27 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:27 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:27 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:27 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:58:27 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 09:58:27 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:58:27 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 09:58:27 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:58:32 --> Config Class Initialized
INFO - 2021-03-06 09:58:32 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:32 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:32 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:32 --> URI Class Initialized
INFO - 2021-03-06 09:58:32 --> Router Class Initialized
INFO - 2021-03-06 09:58:32 --> Output Class Initialized
INFO - 2021-03-06 09:58:32 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:32 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:32 --> Input Class Initialized
INFO - 2021-03-06 09:58:32 --> Language Class Initialized
INFO - 2021-03-06 09:58:32 --> Loader Class Initialized
INFO - 2021-03-06 09:58:32 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:32 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:32 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:32 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:32 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:32 --> Controller Class Initialized
DEBUG - 2021-03-06 09:58:32 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:32 --> Email Class Initialized
INFO - 2021-03-06 09:58:32 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:32 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:32 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:32 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:32 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:58:32 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_b4.php
INFO - 2021-03-06 09:58:32 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 09:58:32 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 09:58:32 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 09:58:32 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_js.php
INFO - 2021-03-06 09:58:32 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 09:58:32 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 09:58:32 --> Final output sent to browser
DEBUG - 2021-03-06 09:58:32 --> Total execution time: 0.0091
INFO - 2021-03-06 09:58:32 --> Config Class Initialized
INFO - 2021-03-06 09:58:32 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:32 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:32 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:32 --> URI Class Initialized
INFO - 2021-03-06 09:58:32 --> Router Class Initialized
INFO - 2021-03-06 09:58:32 --> Output Class Initialized
INFO - 2021-03-06 09:58:32 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:32 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:32 --> Input Class Initialized
INFO - 2021-03-06 09:58:32 --> Language Class Initialized
INFO - 2021-03-06 09:58:32 --> Loader Class Initialized
INFO - 2021-03-06 09:58:32 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:32 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:32 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:32 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:32 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:32 --> Controller Class Initialized
DEBUG - 2021-03-06 09:58:32 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:32 --> Email Class Initialized
INFO - 2021-03-06 09:58:32 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:32 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:32 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:32 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:32 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 09:58:32 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:58:36 --> Config Class Initialized
INFO - 2021-03-06 09:58:36 --> Hooks Class Initialized
DEBUG - 2021-03-06 09:58:36 --> UTF-8 Support Enabled
INFO - 2021-03-06 09:58:36 --> Utf8 Class Initialized
INFO - 2021-03-06 09:58:36 --> URI Class Initialized
INFO - 2021-03-06 09:58:36 --> Router Class Initialized
INFO - 2021-03-06 09:58:36 --> Output Class Initialized
INFO - 2021-03-06 09:58:36 --> Security Class Initialized
DEBUG - 2021-03-06 09:58:36 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 09:58:36 --> Input Class Initialized
INFO - 2021-03-06 09:58:36 --> Language Class Initialized
INFO - 2021-03-06 09:58:36 --> Loader Class Initialized
INFO - 2021-03-06 09:58:36 --> Helper loaded: url_helper
INFO - 2021-03-06 09:58:36 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 09:58:36 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 09:58:36 --> Database Driver Class Initialized
INFO - 2021-03-06 09:58:36 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 09:58:36 --> Controller Class Initialized
DEBUG - 2021-03-06 09:58:36 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 09:58:36 --> Email Class Initialized
INFO - 2021-03-06 09:58:36 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 09:58:36 --> Helper loaded: cookie_helper
INFO - 2021-03-06 09:58:36 --> Helper loaded: language_helper
DEBUG - 2021-03-06 09:58:36 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 09:58:36 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 09:58:36 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 09:58:36 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 09:58:36 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 09:58:36 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 09:58:36 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 09:58:36 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nroafiliado`, `cmbo`, `apno`, `nomcodigo`, `nomdescripcion`, `cantidad`, `codigosanatorio`, `sanatorio`, `thonorarios`, `tgastos`, `importecategoria`, `precio`
FROM `Factu_deta`
WHERE `Mes_Fac` = '10'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '47'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 09:58:36 --> Final output sent to browser
DEBUG - 2021-03-06 09:58:36 --> Total execution time: 0.0139
INFO - 2021-03-06 10:00:01 --> Config Class Initialized
INFO - 2021-03-06 10:00:01 --> Hooks Class Initialized
DEBUG - 2021-03-06 10:00:01 --> UTF-8 Support Enabled
INFO - 2021-03-06 10:00:01 --> Utf8 Class Initialized
INFO - 2021-03-06 10:00:01 --> URI Class Initialized
INFO - 2021-03-06 10:00:01 --> Router Class Initialized
INFO - 2021-03-06 10:00:01 --> Output Class Initialized
INFO - 2021-03-06 10:00:01 --> Security Class Initialized
DEBUG - 2021-03-06 10:00:01 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 10:00:01 --> Input Class Initialized
INFO - 2021-03-06 10:00:01 --> Language Class Initialized
INFO - 2021-03-06 10:00:01 --> Loader Class Initialized
INFO - 2021-03-06 10:00:01 --> Helper loaded: url_helper
INFO - 2021-03-06 10:00:01 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 10:00:01 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 10:00:01 --> Database Driver Class Initialized
INFO - 2021-03-06 10:00:01 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 10:00:01 --> Controller Class Initialized
DEBUG - 2021-03-06 10:00:01 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 10:00:01 --> Email Class Initialized
INFO - 2021-03-06 10:00:01 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 10:00:01 --> Helper loaded: cookie_helper
INFO - 2021-03-06 10:00:01 --> Helper loaded: language_helper
DEBUG - 2021-03-06 10:00:01 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:00:01 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 10:00:01 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 10:00:01 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 10:00:01 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 10:00:01 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 10:00:01 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 10:00:01 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 10:00:01 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 10:00:01 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 10:00:01 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 10:00:01 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 10:00:01 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 10:00:01 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 10:00:01 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 10:00:01 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 10:00:01 --> Final output sent to browser
DEBUG - 2021-03-06 10:00:01 --> Total execution time: 0.0943
INFO - 2021-03-06 10:00:02 --> Config Class Initialized
INFO - 2021-03-06 10:00:02 --> Hooks Class Initialized
DEBUG - 2021-03-06 10:00:02 --> UTF-8 Support Enabled
INFO - 2021-03-06 10:00:02 --> Utf8 Class Initialized
INFO - 2021-03-06 10:00:02 --> URI Class Initialized
INFO - 2021-03-06 10:00:02 --> Router Class Initialized
INFO - 2021-03-06 10:00:02 --> Output Class Initialized
INFO - 2021-03-06 10:00:02 --> Security Class Initialized
DEBUG - 2021-03-06 10:00:02 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 10:00:02 --> Input Class Initialized
INFO - 2021-03-06 10:00:02 --> Language Class Initialized
INFO - 2021-03-06 10:00:02 --> Loader Class Initialized
INFO - 2021-03-06 10:00:02 --> Helper loaded: url_helper
INFO - 2021-03-06 10:00:02 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 10:00:02 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 10:00:02 --> Database Driver Class Initialized
INFO - 2021-03-06 10:00:02 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 10:00:02 --> Controller Class Initialized
DEBUG - 2021-03-06 10:00:02 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 10:00:02 --> Email Class Initialized
INFO - 2021-03-06 10:00:02 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 10:00:02 --> Helper loaded: cookie_helper
INFO - 2021-03-06 10:00:02 --> Helper loaded: language_helper
DEBUG - 2021-03-06 10:00:02 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:00:02 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 10:00:02 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 10:00:02 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 10:00:02 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 10:00:02 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 10:00:02 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 10:00:02 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 10:00:02 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 10:00:09 --> Config Class Initialized
INFO - 2021-03-06 10:00:09 --> Hooks Class Initialized
DEBUG - 2021-03-06 10:00:09 --> UTF-8 Support Enabled
INFO - 2021-03-06 10:00:09 --> Utf8 Class Initialized
INFO - 2021-03-06 10:00:09 --> URI Class Initialized
INFO - 2021-03-06 10:00:09 --> Router Class Initialized
INFO - 2021-03-06 10:00:09 --> Output Class Initialized
INFO - 2021-03-06 10:00:09 --> Security Class Initialized
DEBUG - 2021-03-06 10:00:09 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 10:00:09 --> Input Class Initialized
INFO - 2021-03-06 10:00:09 --> Language Class Initialized
INFO - 2021-03-06 10:00:09 --> Loader Class Initialized
INFO - 2021-03-06 10:00:09 --> Helper loaded: url_helper
INFO - 2021-03-06 10:00:09 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 10:00:09 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 10:00:09 --> Database Driver Class Initialized
INFO - 2021-03-06 10:00:09 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 10:00:09 --> Controller Class Initialized
DEBUG - 2021-03-06 10:00:09 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 10:00:09 --> Email Class Initialized
INFO - 2021-03-06 10:00:09 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 10:00:09 --> Helper loaded: cookie_helper
INFO - 2021-03-06 10:00:09 --> Helper loaded: language_helper
DEBUG - 2021-03-06 10:00:09 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:00:09 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 10:00:09 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 10:00:09 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 10:00:09 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 10:00:09 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 10:00:09 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 10:00:09 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 10:00:09 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 10:00:15 --> Config Class Initialized
INFO - 2021-03-06 10:00:15 --> Hooks Class Initialized
DEBUG - 2021-03-06 10:00:15 --> UTF-8 Support Enabled
INFO - 2021-03-06 10:00:15 --> Utf8 Class Initialized
INFO - 2021-03-06 10:00:15 --> URI Class Initialized
INFO - 2021-03-06 10:00:15 --> Router Class Initialized
INFO - 2021-03-06 10:00:15 --> Output Class Initialized
INFO - 2021-03-06 10:00:15 --> Security Class Initialized
DEBUG - 2021-03-06 10:00:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 10:00:15 --> Input Class Initialized
INFO - 2021-03-06 10:00:15 --> Language Class Initialized
INFO - 2021-03-06 10:00:15 --> Loader Class Initialized
INFO - 2021-03-06 10:00:15 --> Helper loaded: url_helper
INFO - 2021-03-06 10:00:15 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 10:00:15 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 10:00:15 --> Database Driver Class Initialized
INFO - 2021-03-06 10:00:15 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 10:00:15 --> Controller Class Initialized
DEBUG - 2021-03-06 10:00:15 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 10:00:15 --> Email Class Initialized
INFO - 2021-03-06 10:00:15 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 10:00:15 --> Helper loaded: cookie_helper
INFO - 2021-03-06 10:00:15 --> Helper loaded: language_helper
DEBUG - 2021-03-06 10:00:15 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:00:15 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 10:00:15 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 10:00:15 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 10:00:15 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 10:00:15 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 10:00:15 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 10:00:15 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 10:00:15 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 10:00:15 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_b4.php
INFO - 2021-03-06 10:00:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 10:00:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 10:00:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 10:00:15 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_js.php
INFO - 2021-03-06 10:00:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 10:00:15 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 10:00:15 --> Final output sent to browser
DEBUG - 2021-03-06 10:00:15 --> Total execution time: 0.0087
INFO - 2021-03-06 10:00:16 --> Config Class Initialized
INFO - 2021-03-06 10:00:16 --> Hooks Class Initialized
DEBUG - 2021-03-06 10:00:16 --> UTF-8 Support Enabled
INFO - 2021-03-06 10:00:16 --> Utf8 Class Initialized
INFO - 2021-03-06 10:00:16 --> URI Class Initialized
INFO - 2021-03-06 10:00:16 --> Router Class Initialized
INFO - 2021-03-06 10:00:16 --> Output Class Initialized
INFO - 2021-03-06 10:00:16 --> Security Class Initialized
DEBUG - 2021-03-06 10:00:16 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 10:00:16 --> Input Class Initialized
INFO - 2021-03-06 10:00:16 --> Language Class Initialized
INFO - 2021-03-06 10:00:16 --> Loader Class Initialized
INFO - 2021-03-06 10:00:16 --> Helper loaded: url_helper
INFO - 2021-03-06 10:00:16 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 10:00:16 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 10:00:16 --> Database Driver Class Initialized
INFO - 2021-03-06 10:00:16 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 10:00:16 --> Controller Class Initialized
DEBUG - 2021-03-06 10:00:16 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 10:00:16 --> Email Class Initialized
INFO - 2021-03-06 10:00:16 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 10:00:16 --> Helper loaded: cookie_helper
INFO - 2021-03-06 10:00:16 --> Helper loaded: language_helper
DEBUG - 2021-03-06 10:00:16 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:00:16 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 10:00:16 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 10:00:16 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 10:00:16 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 10:00:16 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 10:00:16 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 10:00:16 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 10:00:16 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 10:00:20 --> Config Class Initialized
INFO - 2021-03-06 10:00:20 --> Hooks Class Initialized
DEBUG - 2021-03-06 10:00:20 --> UTF-8 Support Enabled
INFO - 2021-03-06 10:00:20 --> Utf8 Class Initialized
INFO - 2021-03-06 10:00:20 --> URI Class Initialized
INFO - 2021-03-06 10:00:20 --> Router Class Initialized
INFO - 2021-03-06 10:00:20 --> Output Class Initialized
INFO - 2021-03-06 10:00:20 --> Security Class Initialized
DEBUG - 2021-03-06 10:00:20 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 10:00:20 --> Input Class Initialized
INFO - 2021-03-06 10:00:20 --> Language Class Initialized
INFO - 2021-03-06 10:00:20 --> Loader Class Initialized
INFO - 2021-03-06 10:00:20 --> Helper loaded: url_helper
INFO - 2021-03-06 10:00:20 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 10:00:20 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 10:00:20 --> Database Driver Class Initialized
INFO - 2021-03-06 10:00:20 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 10:00:20 --> Controller Class Initialized
DEBUG - 2021-03-06 10:00:20 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 10:00:20 --> Email Class Initialized
INFO - 2021-03-06 10:00:20 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 10:00:20 --> Helper loaded: cookie_helper
INFO - 2021-03-06 10:00:20 --> Helper loaded: language_helper
DEBUG - 2021-03-06 10:00:20 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:00:20 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 10:00:20 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 10:00:20 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 10:00:20 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 10:00:20 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 10:00:20 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 10:00:20 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nroafiliado`, `cmbo`, `apno`, `nomcodigo`, `nomdescripcion`, `cantidad`, `codigosanatorio`, `sanatorio`, `thonorarios`, `tgastos`, `importecategoria`, `precio`
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '2'
AND `IDNroInscripcionEfector` = '2671'
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 10:00:20 --> Final output sent to browser
DEBUG - 2021-03-06 10:00:20 --> Total execution time: 0.0066
INFO - 2021-03-06 10:00:50 --> Config Class Initialized
INFO - 2021-03-06 10:00:50 --> Hooks Class Initialized
DEBUG - 2021-03-06 10:00:50 --> UTF-8 Support Enabled
INFO - 2021-03-06 10:00:50 --> Utf8 Class Initialized
INFO - 2021-03-06 10:00:50 --> URI Class Initialized
INFO - 2021-03-06 10:00:50 --> Router Class Initialized
INFO - 2021-03-06 10:00:50 --> Output Class Initialized
INFO - 2021-03-06 10:00:50 --> Security Class Initialized
DEBUG - 2021-03-06 10:00:50 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 10:00:50 --> Input Class Initialized
INFO - 2021-03-06 10:00:50 --> Language Class Initialized
INFO - 2021-03-06 10:00:50 --> Loader Class Initialized
INFO - 2021-03-06 10:00:50 --> Helper loaded: url_helper
INFO - 2021-03-06 10:00:50 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 10:00:50 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 10:00:50 --> Database Driver Class Initialized
INFO - 2021-03-06 10:00:50 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 10:00:50 --> Controller Class Initialized
DEBUG - 2021-03-06 10:00:50 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 10:00:50 --> Email Class Initialized
INFO - 2021-03-06 10:00:50 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 10:00:50 --> Helper loaded: cookie_helper
INFO - 2021-03-06 10:00:50 --> Helper loaded: language_helper
DEBUG - 2021-03-06 10:00:50 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:00:50 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 10:00:50 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 10:00:50 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 10:00:50 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 10:00:50 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 10:00:50 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 10:00:50 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 10:00:50 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 10:00:50 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 10:00:50 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 10:00:50 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 10:00:50 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 10:00:50 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 10:00:50 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 10:00:50 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 10:00:50 --> Final output sent to browser
DEBUG - 2021-03-06 10:00:50 --> Total execution time: 0.0087
INFO - 2021-03-06 10:00:51 --> Config Class Initialized
INFO - 2021-03-06 10:00:51 --> Hooks Class Initialized
DEBUG - 2021-03-06 10:00:51 --> UTF-8 Support Enabled
INFO - 2021-03-06 10:00:51 --> Utf8 Class Initialized
INFO - 2021-03-06 10:00:51 --> URI Class Initialized
INFO - 2021-03-06 10:00:51 --> Router Class Initialized
INFO - 2021-03-06 10:00:51 --> Output Class Initialized
INFO - 2021-03-06 10:00:51 --> Security Class Initialized
DEBUG - 2021-03-06 10:00:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 10:00:51 --> Input Class Initialized
INFO - 2021-03-06 10:00:51 --> Language Class Initialized
INFO - 2021-03-06 10:00:51 --> Loader Class Initialized
INFO - 2021-03-06 10:00:51 --> Helper loaded: url_helper
INFO - 2021-03-06 10:00:51 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 10:00:51 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 10:00:51 --> Database Driver Class Initialized
INFO - 2021-03-06 10:00:51 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 10:00:51 --> Controller Class Initialized
DEBUG - 2021-03-06 10:00:51 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 10:00:51 --> Email Class Initialized
INFO - 2021-03-06 10:00:51 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 10:00:51 --> Helper loaded: cookie_helper
INFO - 2021-03-06 10:00:51 --> Helper loaded: language_helper
DEBUG - 2021-03-06 10:00:51 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:00:51 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 10:00:51 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 10:00:51 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 10:00:51 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 10:00:51 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 10:00:51 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 10:00:51 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 10:00:51 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 10:00:54 --> Config Class Initialized
INFO - 2021-03-06 10:00:54 --> Hooks Class Initialized
DEBUG - 2021-03-06 10:00:54 --> UTF-8 Support Enabled
INFO - 2021-03-06 10:00:54 --> Utf8 Class Initialized
INFO - 2021-03-06 10:00:54 --> URI Class Initialized
INFO - 2021-03-06 10:00:54 --> Router Class Initialized
INFO - 2021-03-06 10:00:54 --> Output Class Initialized
INFO - 2021-03-06 10:00:54 --> Security Class Initialized
DEBUG - 2021-03-06 10:00:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 10:00:54 --> Input Class Initialized
INFO - 2021-03-06 10:00:54 --> Language Class Initialized
INFO - 2021-03-06 10:00:54 --> Loader Class Initialized
INFO - 2021-03-06 10:00:54 --> Helper loaded: url_helper
INFO - 2021-03-06 10:00:54 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 10:00:54 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 10:00:54 --> Database Driver Class Initialized
INFO - 2021-03-06 10:00:54 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 10:00:54 --> Controller Class Initialized
DEBUG - 2021-03-06 10:00:54 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 10:00:54 --> Email Class Initialized
INFO - 2021-03-06 10:00:54 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 10:00:54 --> Helper loaded: cookie_helper
INFO - 2021-03-06 10:00:54 --> Helper loaded: language_helper
DEBUG - 2021-03-06 10:00:54 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:00:54 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 10:00:54 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 10:00:54 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 10:00:54 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 10:00:54 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 10:00:54 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 10:00:54 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 10:00:54 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 10:00:58 --> Config Class Initialized
INFO - 2021-03-06 10:00:58 --> Hooks Class Initialized
DEBUG - 2021-03-06 10:00:58 --> UTF-8 Support Enabled
INFO - 2021-03-06 10:00:58 --> Utf8 Class Initialized
INFO - 2021-03-06 10:00:58 --> URI Class Initialized
INFO - 2021-03-06 10:00:58 --> Router Class Initialized
INFO - 2021-03-06 10:00:58 --> Output Class Initialized
INFO - 2021-03-06 10:00:58 --> Security Class Initialized
DEBUG - 2021-03-06 10:00:58 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 10:00:58 --> Input Class Initialized
INFO - 2021-03-06 10:00:58 --> Language Class Initialized
INFO - 2021-03-06 10:00:58 --> Loader Class Initialized
INFO - 2021-03-06 10:00:58 --> Helper loaded: url_helper
INFO - 2021-03-06 10:00:58 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 10:00:58 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 10:00:58 --> Database Driver Class Initialized
INFO - 2021-03-06 10:00:58 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 10:00:58 --> Controller Class Initialized
INFO - 2021-03-06 10:00:58 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 10:00:58 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 10:00:58 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 10:00:58 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 10:00:58 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 10:00:58 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 10:00:58 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 10:00:58 --> Email Class Initialized
INFO - 2021-03-06 10:00:58 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 10:00:58 --> Helper loaded: cookie_helper
INFO - 2021-03-06 10:00:58 --> Helper loaded: language_helper
DEBUG - 2021-03-06 10:00:58 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:00:58 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 10:00:58 --> Helper loaded: form_helper
INFO - 2021-03-06 10:00:58 --> Form Validation Class Initialized
INFO - 2021-03-06 10:00:58 --> Language file loaded: language/english/auth_lang.php
INFO - 2021-03-06 10:00:58 --> Config Class Initialized
INFO - 2021-03-06 10:00:58 --> Hooks Class Initialized
DEBUG - 2021-03-06 10:00:58 --> UTF-8 Support Enabled
INFO - 2021-03-06 10:00:58 --> Utf8 Class Initialized
INFO - 2021-03-06 10:00:58 --> URI Class Initialized
INFO - 2021-03-06 10:00:58 --> Router Class Initialized
INFO - 2021-03-06 10:00:58 --> Output Class Initialized
INFO - 2021-03-06 10:00:58 --> Security Class Initialized
DEBUG - 2021-03-06 10:00:58 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 10:00:58 --> Input Class Initialized
INFO - 2021-03-06 10:00:58 --> Language Class Initialized
INFO - 2021-03-06 10:00:58 --> Loader Class Initialized
INFO - 2021-03-06 10:00:58 --> Helper loaded: url_helper
INFO - 2021-03-06 10:00:58 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 10:00:58 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 10:00:58 --> Database Driver Class Initialized
INFO - 2021-03-06 10:00:58 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 10:00:58 --> Controller Class Initialized
INFO - 2021-03-06 10:00:58 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 10:00:58 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 10:00:58 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 10:00:58 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 10:00:58 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 10:00:58 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 10:00:58 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 10:00:58 --> Email Class Initialized
INFO - 2021-03-06 10:00:58 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 10:00:58 --> Helper loaded: cookie_helper
INFO - 2021-03-06 10:00:58 --> Helper loaded: language_helper
DEBUG - 2021-03-06 10:00:58 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:00:58 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 10:00:58 --> Helper loaded: form_helper
INFO - 2021-03-06 10:00:58 --> Form Validation Class Initialized
INFO - 2021-03-06 10:00:58 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 10:00:58 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:00:58 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 10:00:58 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 10:00:58 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 10:00:58 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 10:00:58 --> Final output sent to browser
DEBUG - 2021-03-06 10:00:58 --> Total execution time: 0.0075
INFO - 2021-03-06 10:29:34 --> Config Class Initialized
INFO - 2021-03-06 10:29:34 --> Hooks Class Initialized
DEBUG - 2021-03-06 10:29:34 --> UTF-8 Support Enabled
INFO - 2021-03-06 10:29:34 --> Utf8 Class Initialized
INFO - 2021-03-06 10:29:34 --> URI Class Initialized
DEBUG - 2021-03-06 10:29:34 --> No URI present. Default controller set.
INFO - 2021-03-06 10:29:34 --> Router Class Initialized
INFO - 2021-03-06 10:29:34 --> Output Class Initialized
INFO - 2021-03-06 10:29:34 --> Security Class Initialized
DEBUG - 2021-03-06 10:29:34 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 10:29:34 --> Input Class Initialized
INFO - 2021-03-06 10:29:34 --> Language Class Initialized
INFO - 2021-03-06 10:29:34 --> Loader Class Initialized
INFO - 2021-03-06 10:29:34 --> Helper loaded: url_helper
INFO - 2021-03-06 10:29:34 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 10:29:34 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 10:29:34 --> Database Driver Class Initialized
INFO - 2021-03-06 10:29:34 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 10:29:34 --> Controller Class Initialized
INFO - 2021-03-06 10:29:34 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 10:29:34 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 10:29:34 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 10:29:34 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 10:29:34 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 10:29:34 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 10:29:34 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 10:29:34 --> Email Class Initialized
INFO - 2021-03-06 10:29:34 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 10:29:34 --> Helper loaded: cookie_helper
INFO - 2021-03-06 10:29:34 --> Helper loaded: language_helper
DEBUG - 2021-03-06 10:29:34 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:29:34 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 10:29:34 --> Helper loaded: form_helper
INFO - 2021-03-06 10:29:34 --> Form Validation Class Initialized
INFO - 2021-03-06 10:29:34 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 10:29:34 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 10:29:34 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 10:29:34 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 10:29:34 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 10:29:34 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 10:29:34 --> Final output sent to browser
DEBUG - 2021-03-06 10:29:34 --> Total execution time: 0.0073
INFO - 2021-03-06 11:54:43 --> Config Class Initialized
INFO - 2021-03-06 11:54:43 --> Hooks Class Initialized
DEBUG - 2021-03-06 11:54:43 --> UTF-8 Support Enabled
INFO - 2021-03-06 11:54:43 --> Utf8 Class Initialized
INFO - 2021-03-06 11:54:43 --> URI Class Initialized
DEBUG - 2021-03-06 11:54:43 --> No URI present. Default controller set.
INFO - 2021-03-06 11:54:43 --> Router Class Initialized
INFO - 2021-03-06 11:54:43 --> Output Class Initialized
INFO - 2021-03-06 11:54:43 --> Security Class Initialized
DEBUG - 2021-03-06 11:54:43 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 11:54:43 --> Input Class Initialized
INFO - 2021-03-06 11:54:43 --> Language Class Initialized
INFO - 2021-03-06 11:54:43 --> Loader Class Initialized
INFO - 2021-03-06 11:54:43 --> Helper loaded: url_helper
INFO - 2021-03-06 11:54:43 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 11:54:43 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 11:54:43 --> Database Driver Class Initialized
INFO - 2021-03-06 11:54:43 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 11:54:43 --> Controller Class Initialized
INFO - 2021-03-06 11:54:43 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 11:54:43 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 11:54:43 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 11:54:43 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 11:54:43 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 11:54:43 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 11:54:43 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 11:54:43 --> Email Class Initialized
INFO - 2021-03-06 11:54:43 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 11:54:43 --> Helper loaded: cookie_helper
INFO - 2021-03-06 11:54:43 --> Helper loaded: language_helper
DEBUG - 2021-03-06 11:54:43 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 11:54:43 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 11:54:43 --> Helper loaded: form_helper
INFO - 2021-03-06 11:54:43 --> Form Validation Class Initialized
INFO - 2021-03-06 11:54:43 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 11:54:43 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 11:54:43 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 11:54:43 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 11:54:43 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 11:54:43 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 11:54:43 --> Final output sent to browser
DEBUG - 2021-03-06 11:54:43 --> Total execution time: 0.0071
INFO - 2021-03-06 12:04:06 --> Config Class Initialized
INFO - 2021-03-06 12:04:06 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:04:06 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:04:06 --> Utf8 Class Initialized
INFO - 2021-03-06 12:04:06 --> URI Class Initialized
INFO - 2021-03-06 12:04:06 --> Router Class Initialized
INFO - 2021-03-06 12:04:06 --> Output Class Initialized
INFO - 2021-03-06 12:04:06 --> Security Class Initialized
DEBUG - 2021-03-06 12:04:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:04:06 --> Input Class Initialized
INFO - 2021-03-06 12:04:06 --> Language Class Initialized
INFO - 2021-03-06 12:04:06 --> Loader Class Initialized
INFO - 2021-03-06 12:04:06 --> Helper loaded: url_helper
INFO - 2021-03-06 12:04:06 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:04:06 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:04:06 --> Database Driver Class Initialized
INFO - 2021-03-06 12:04:06 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:04:06 --> Controller Class Initialized
DEBUG - 2021-03-06 12:04:06 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:04:06 --> Email Class Initialized
INFO - 2021-03-06 12:04:06 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:04:06 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:04:06 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:04:06 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:04:06 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:04:06 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:04:06 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:04:06 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 12:04:06 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 12:04:06 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:04:07 --> Config Class Initialized
INFO - 2021-03-06 12:04:07 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:04:07 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:04:07 --> Utf8 Class Initialized
INFO - 2021-03-06 12:04:07 --> URI Class Initialized
INFO - 2021-03-06 12:04:07 --> Router Class Initialized
INFO - 2021-03-06 12:04:07 --> Output Class Initialized
INFO - 2021-03-06 12:04:07 --> Security Class Initialized
DEBUG - 2021-03-06 12:04:07 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:04:07 --> Input Class Initialized
INFO - 2021-03-06 12:04:07 --> Language Class Initialized
INFO - 2021-03-06 12:04:07 --> Loader Class Initialized
INFO - 2021-03-06 12:04:07 --> Helper loaded: url_helper
INFO - 2021-03-06 12:04:07 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:04:07 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:04:07 --> Database Driver Class Initialized
INFO - 2021-03-06 12:04:07 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:04:07 --> Controller Class Initialized
INFO - 2021-03-06 12:04:07 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:04:07 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:04:07 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:04:07 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 12:04:07 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:04:07 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 12:04:07 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:04:07 --> Email Class Initialized
INFO - 2021-03-06 12:04:07 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:04:07 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:04:07 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:04:07 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:04:07 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:04:07 --> Helper loaded: form_helper
INFO - 2021-03-06 12:04:07 --> Form Validation Class Initialized
INFO - 2021-03-06 12:04:07 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 12:04:07 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:04:07 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 12:04:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 12:04:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 12:04:07 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 12:04:07 --> Final output sent to browser
DEBUG - 2021-03-06 12:04:07 --> Total execution time: 0.0077
INFO - 2021-03-06 12:17:47 --> Config Class Initialized
INFO - 2021-03-06 12:17:47 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:17:47 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:17:47 --> Utf8 Class Initialized
INFO - 2021-03-06 12:17:47 --> URI Class Initialized
INFO - 2021-03-06 12:17:47 --> Router Class Initialized
INFO - 2021-03-06 12:17:47 --> Output Class Initialized
INFO - 2021-03-06 12:17:47 --> Security Class Initialized
DEBUG - 2021-03-06 12:17:47 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:17:47 --> Input Class Initialized
INFO - 2021-03-06 12:17:47 --> Language Class Initialized
INFO - 2021-03-06 12:17:47 --> Loader Class Initialized
INFO - 2021-03-06 12:17:47 --> Helper loaded: url_helper
INFO - 2021-03-06 12:17:47 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:17:47 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:17:47 --> Database Driver Class Initialized
INFO - 2021-03-06 12:17:47 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:17:47 --> Controller Class Initialized
INFO - 2021-03-06 12:17:47 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:17:47 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:17:47 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:17:47 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 12:17:47 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:17:47 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 12:17:47 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:17:47 --> Email Class Initialized
INFO - 2021-03-06 12:17:47 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:17:47 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:17:47 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:17:47 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:17:47 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:17:47 --> Helper loaded: form_helper
INFO - 2021-03-06 12:17:47 --> Form Validation Class Initialized
INFO - 2021-03-06 12:17:47 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 12:17:47 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:17:47 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 12:17:47 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 12:17:47 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 12:17:47 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 12:17:47 --> Final output sent to browser
DEBUG - 2021-03-06 12:17:47 --> Total execution time: 0.0078
INFO - 2021-03-06 12:20:52 --> Config Class Initialized
INFO - 2021-03-06 12:20:52 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:20:52 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:20:52 --> Utf8 Class Initialized
INFO - 2021-03-06 12:20:52 --> URI Class Initialized
DEBUG - 2021-03-06 12:20:52 --> No URI present. Default controller set.
INFO - 2021-03-06 12:20:52 --> Router Class Initialized
INFO - 2021-03-06 12:20:52 --> Output Class Initialized
INFO - 2021-03-06 12:20:52 --> Security Class Initialized
DEBUG - 2021-03-06 12:20:52 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:20:52 --> Input Class Initialized
INFO - 2021-03-06 12:20:52 --> Language Class Initialized
INFO - 2021-03-06 12:20:52 --> Loader Class Initialized
INFO - 2021-03-06 12:20:52 --> Helper loaded: url_helper
INFO - 2021-03-06 12:20:52 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:20:52 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:20:52 --> Database Driver Class Initialized
INFO - 2021-03-06 12:20:52 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:20:52 --> Controller Class Initialized
INFO - 2021-03-06 12:20:52 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:20:52 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:20:52 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:20:52 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 12:20:52 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:20:52 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 12:20:52 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:20:52 --> Email Class Initialized
INFO - 2021-03-06 12:20:52 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:20:52 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:20:52 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:20:52 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:20:52 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:20:52 --> Helper loaded: form_helper
INFO - 2021-03-06 12:20:52 --> Form Validation Class Initialized
INFO - 2021-03-06 12:20:52 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 12:20:52 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:20:52 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 12:20:52 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 12:20:52 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 12:20:52 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 12:20:52 --> Final output sent to browser
DEBUG - 2021-03-06 12:20:52 --> Total execution time: 0.0072
INFO - 2021-03-06 12:21:18 --> Config Class Initialized
INFO - 2021-03-06 12:21:18 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:21:18 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:21:18 --> Utf8 Class Initialized
INFO - 2021-03-06 12:21:18 --> URI Class Initialized
DEBUG - 2021-03-06 12:21:18 --> No URI present. Default controller set.
INFO - 2021-03-06 12:21:18 --> Router Class Initialized
INFO - 2021-03-06 12:21:18 --> Output Class Initialized
INFO - 2021-03-06 12:21:18 --> Security Class Initialized
DEBUG - 2021-03-06 12:21:18 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:21:18 --> Input Class Initialized
INFO - 2021-03-06 12:21:18 --> Language Class Initialized
INFO - 2021-03-06 12:21:18 --> Loader Class Initialized
INFO - 2021-03-06 12:21:18 --> Helper loaded: url_helper
INFO - 2021-03-06 12:21:18 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:21:18 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:21:18 --> Database Driver Class Initialized
INFO - 2021-03-06 12:21:18 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:21:18 --> Controller Class Initialized
INFO - 2021-03-06 12:21:18 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:21:18 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:21:18 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:21:18 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 12:21:18 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:21:18 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 12:21:18 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:21:18 --> Email Class Initialized
INFO - 2021-03-06 12:21:18 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:21:18 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:21:18 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:21:18 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:21:18 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:21:18 --> Helper loaded: form_helper
INFO - 2021-03-06 12:21:18 --> Form Validation Class Initialized
INFO - 2021-03-06 12:21:18 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 12:21:18 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:21:18 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 12:21:18 --> Helper loaded: date_helper
INFO - 2021-03-06 12:21:18 --> Config Class Initialized
INFO - 2021-03-06 12:21:18 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:21:18 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:21:18 --> Utf8 Class Initialized
INFO - 2021-03-06 12:21:18 --> URI Class Initialized
INFO - 2021-03-06 12:21:18 --> Router Class Initialized
INFO - 2021-03-06 12:21:18 --> Output Class Initialized
INFO - 2021-03-06 12:21:18 --> Security Class Initialized
DEBUG - 2021-03-06 12:21:18 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:21:18 --> Input Class Initialized
INFO - 2021-03-06 12:21:18 --> Language Class Initialized
INFO - 2021-03-06 12:21:18 --> Loader Class Initialized
INFO - 2021-03-06 12:21:18 --> Helper loaded: url_helper
INFO - 2021-03-06 12:21:18 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:21:18 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:21:18 --> Database Driver Class Initialized
INFO - 2021-03-06 12:21:18 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:21:18 --> Controller Class Initialized
INFO - 2021-03-06 12:21:18 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:21:18 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:21:18 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:21:18 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 12:21:18 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:21:18 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 12:21:18 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:21:18 --> Email Class Initialized
INFO - 2021-03-06 12:21:18 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:21:18 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:21:18 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:21:18 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:21:18 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:21:18 --> Helper loaded: form_helper
INFO - 2021-03-06 12:21:18 --> Form Validation Class Initialized
INFO - 2021-03-06 12:21:18 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 12:21:18 --> matri prov
ERROR - 2021-03-06 12:21:18 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '2283'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 12:21:18 --> usu osep
ERROR - 2021-03-06 12:21:18 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '2169'
INFO - 2021-03-06 12:21:18 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 12:21:18 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 12:21:18 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 12:21:18 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 12:21:18 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 12:21:18 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 12:21:18 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 12:21:18 --> Final output sent to browser
DEBUG - 2021-03-06 12:21:18 --> Total execution time: 0.0123
INFO - 2021-03-06 12:22:33 --> Config Class Initialized
INFO - 2021-03-06 12:22:33 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:22:33 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:22:33 --> Utf8 Class Initialized
INFO - 2021-03-06 12:22:33 --> URI Class Initialized
INFO - 2021-03-06 12:22:33 --> Router Class Initialized
INFO - 2021-03-06 12:22:33 --> Output Class Initialized
INFO - 2021-03-06 12:22:33 --> Security Class Initialized
DEBUG - 2021-03-06 12:22:33 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:22:33 --> Input Class Initialized
INFO - 2021-03-06 12:22:33 --> Language Class Initialized
INFO - 2021-03-06 12:22:33 --> Loader Class Initialized
INFO - 2021-03-06 12:22:33 --> Helper loaded: url_helper
INFO - 2021-03-06 12:22:33 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:22:33 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:22:33 --> Database Driver Class Initialized
INFO - 2021-03-06 12:22:33 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:22:33 --> Controller Class Initialized
DEBUG - 2021-03-06 12:22:33 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:22:33 --> Email Class Initialized
INFO - 2021-03-06 12:22:33 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:22:33 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:22:33 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:22:33 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:22:33 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:22:33 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:22:33 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:22:33 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:22:33 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 12:22:33 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:22:33 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 12:22:33 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 12:22:33 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 12:22:33 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 12:22:33 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 12:22:33 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 12:22:33 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 12:22:33 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 12:22:33 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 12:22:33 --> Final output sent to browser
DEBUG - 2021-03-06 12:22:33 --> Total execution time: 0.0083
INFO - 2021-03-06 12:22:34 --> Config Class Initialized
INFO - 2021-03-06 12:22:34 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:22:34 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:22:34 --> Utf8 Class Initialized
INFO - 2021-03-06 12:22:34 --> URI Class Initialized
INFO - 2021-03-06 12:22:34 --> Router Class Initialized
INFO - 2021-03-06 12:22:34 --> Output Class Initialized
INFO - 2021-03-06 12:22:34 --> Security Class Initialized
DEBUG - 2021-03-06 12:22:34 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:22:34 --> Input Class Initialized
INFO - 2021-03-06 12:22:34 --> Language Class Initialized
INFO - 2021-03-06 12:22:34 --> Loader Class Initialized
INFO - 2021-03-06 12:22:34 --> Helper loaded: url_helper
INFO - 2021-03-06 12:22:34 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:22:34 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:22:34 --> Database Driver Class Initialized
INFO - 2021-03-06 12:22:34 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:22:34 --> Controller Class Initialized
DEBUG - 2021-03-06 12:22:34 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:22:34 --> Email Class Initialized
INFO - 2021-03-06 12:22:34 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:22:34 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:22:34 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:22:34 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:22:34 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:22:34 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:22:34 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:22:34 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:22:34 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 12:22:34 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:22:34 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 12:22:34 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 12:22:40 --> Config Class Initialized
INFO - 2021-03-06 12:22:40 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:22:40 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:22:40 --> Utf8 Class Initialized
INFO - 2021-03-06 12:22:40 --> URI Class Initialized
INFO - 2021-03-06 12:22:40 --> Router Class Initialized
INFO - 2021-03-06 12:22:40 --> Output Class Initialized
INFO - 2021-03-06 12:22:40 --> Security Class Initialized
DEBUG - 2021-03-06 12:22:40 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:22:40 --> Input Class Initialized
INFO - 2021-03-06 12:22:40 --> Language Class Initialized
INFO - 2021-03-06 12:22:40 --> Loader Class Initialized
INFO - 2021-03-06 12:22:40 --> Helper loaded: url_helper
INFO - 2021-03-06 12:22:40 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:22:40 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:22:40 --> Database Driver Class Initialized
INFO - 2021-03-06 12:22:40 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:22:40 --> Controller Class Initialized
DEBUG - 2021-03-06 12:22:40 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:22:40 --> Email Class Initialized
INFO - 2021-03-06 12:22:40 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:22:40 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:22:40 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:22:40 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:22:40 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:22:40 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:22:40 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:22:40 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:22:40 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 12:22:40 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:22:40 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 12:22:40 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 12:22:42 --> Config Class Initialized
INFO - 2021-03-06 12:22:42 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:22:42 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:22:42 --> Utf8 Class Initialized
INFO - 2021-03-06 12:22:42 --> URI Class Initialized
INFO - 2021-03-06 12:22:42 --> Router Class Initialized
INFO - 2021-03-06 12:22:42 --> Output Class Initialized
INFO - 2021-03-06 12:22:42 --> Security Class Initialized
DEBUG - 2021-03-06 12:22:42 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:22:42 --> Input Class Initialized
INFO - 2021-03-06 12:22:42 --> Language Class Initialized
INFO - 2021-03-06 12:22:42 --> Loader Class Initialized
INFO - 2021-03-06 12:22:42 --> Helper loaded: url_helper
INFO - 2021-03-06 12:22:42 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:22:42 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:22:42 --> Database Driver Class Initialized
INFO - 2021-03-06 12:22:42 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:22:42 --> Controller Class Initialized
DEBUG - 2021-03-06 12:22:42 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:22:42 --> Email Class Initialized
INFO - 2021-03-06 12:22:42 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:22:42 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:22:42 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:22:42 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:22:42 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:22:42 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:22:42 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:22:42 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:22:42 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 12:22:42 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:22:42 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 12:22:42 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 12:22:47 --> Config Class Initialized
INFO - 2021-03-06 12:22:47 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:22:47 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:22:47 --> Utf8 Class Initialized
INFO - 2021-03-06 12:22:47 --> URI Class Initialized
INFO - 2021-03-06 12:22:47 --> Router Class Initialized
INFO - 2021-03-06 12:22:47 --> Output Class Initialized
INFO - 2021-03-06 12:22:47 --> Security Class Initialized
DEBUG - 2021-03-06 12:22:47 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:22:47 --> Input Class Initialized
INFO - 2021-03-06 12:22:47 --> Language Class Initialized
INFO - 2021-03-06 12:22:47 --> Loader Class Initialized
INFO - 2021-03-06 12:22:47 --> Helper loaded: url_helper
INFO - 2021-03-06 12:22:47 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:22:47 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:22:47 --> Database Driver Class Initialized
INFO - 2021-03-06 12:22:47 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:22:47 --> Controller Class Initialized
DEBUG - 2021-03-06 12:22:47 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:22:47 --> Email Class Initialized
INFO - 2021-03-06 12:22:47 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:22:47 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:22:47 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:22:47 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:22:47 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:22:47 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:22:47 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:22:47 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:22:47 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 12:22:47 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:22:47 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 12:22:47 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 12:25:02 --> Config Class Initialized
INFO - 2021-03-06 12:25:02 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:25:02 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:25:02 --> Utf8 Class Initialized
INFO - 2021-03-06 12:25:02 --> URI Class Initialized
INFO - 2021-03-06 12:25:02 --> Router Class Initialized
INFO - 2021-03-06 12:25:02 --> Output Class Initialized
INFO - 2021-03-06 12:25:02 --> Security Class Initialized
DEBUG - 2021-03-06 12:25:02 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:25:02 --> Input Class Initialized
INFO - 2021-03-06 12:25:02 --> Language Class Initialized
INFO - 2021-03-06 12:25:02 --> Loader Class Initialized
INFO - 2021-03-06 12:25:02 --> Helper loaded: url_helper
INFO - 2021-03-06 12:25:02 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:25:02 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:25:02 --> Database Driver Class Initialized
INFO - 2021-03-06 12:25:02 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:25:02 --> Controller Class Initialized
INFO - 2021-03-06 12:25:02 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:25:02 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:25:02 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:25:02 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 12:25:02 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:25:02 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 12:25:02 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:25:02 --> Email Class Initialized
INFO - 2021-03-06 12:25:02 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:25:02 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:25:02 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:25:02 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:25:02 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:25:02 --> Helper loaded: form_helper
INFO - 2021-03-06 12:25:02 --> Form Validation Class Initialized
INFO - 2021-03-06 12:25:02 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 12:25:02 --> matri prov
ERROR - 2021-03-06 12:25:02 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '2283'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 12:25:02 --> usu osep
ERROR - 2021-03-06 12:25:02 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '2169'
INFO - 2021-03-06 12:25:02 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 12:25:02 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 12:25:02 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 12:25:02 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 12:25:02 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 12:25:02 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 12:25:02 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 12:25:02 --> Final output sent to browser
DEBUG - 2021-03-06 12:25:02 --> Total execution time: 0.0097
INFO - 2021-03-06 12:34:00 --> Config Class Initialized
INFO - 2021-03-06 12:34:00 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:34:00 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:34:00 --> Utf8 Class Initialized
INFO - 2021-03-06 12:34:00 --> URI Class Initialized
DEBUG - 2021-03-06 12:34:00 --> No URI present. Default controller set.
INFO - 2021-03-06 12:34:00 --> Router Class Initialized
INFO - 2021-03-06 12:34:00 --> Output Class Initialized
INFO - 2021-03-06 12:34:00 --> Security Class Initialized
DEBUG - 2021-03-06 12:34:00 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:34:00 --> Input Class Initialized
INFO - 2021-03-06 12:34:00 --> Language Class Initialized
INFO - 2021-03-06 12:34:00 --> Loader Class Initialized
INFO - 2021-03-06 12:34:00 --> Helper loaded: url_helper
INFO - 2021-03-06 12:34:00 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:34:00 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:34:00 --> Database Driver Class Initialized
INFO - 2021-03-06 12:34:00 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:34:00 --> Controller Class Initialized
INFO - 2021-03-06 12:34:00 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:34:00 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:34:00 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:34:00 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 12:34:00 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:34:00 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 12:34:00 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:34:00 --> Email Class Initialized
INFO - 2021-03-06 12:34:00 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:34:00 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:34:00 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:34:00 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:34:00 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:34:00 --> Helper loaded: form_helper
INFO - 2021-03-06 12:34:00 --> Form Validation Class Initialized
INFO - 2021-03-06 12:34:00 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 12:34:00 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:34:00 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 12:34:00 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 12:34:00 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 12:34:00 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 12:34:00 --> Final output sent to browser
DEBUG - 2021-03-06 12:34:00 --> Total execution time: 0.0076
INFO - 2021-03-06 12:53:45 --> Config Class Initialized
INFO - 2021-03-06 12:53:45 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:53:45 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:53:45 --> Utf8 Class Initialized
INFO - 2021-03-06 12:53:45 --> URI Class Initialized
INFO - 2021-03-06 12:53:45 --> Router Class Initialized
INFO - 2021-03-06 12:53:45 --> Output Class Initialized
INFO - 2021-03-06 12:53:45 --> Security Class Initialized
DEBUG - 2021-03-06 12:53:45 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:53:45 --> Input Class Initialized
INFO - 2021-03-06 12:53:45 --> Language Class Initialized
INFO - 2021-03-06 12:53:45 --> Loader Class Initialized
INFO - 2021-03-06 12:53:45 --> Helper loaded: url_helper
INFO - 2021-03-06 12:53:45 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:53:45 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:53:45 --> Database Driver Class Initialized
INFO - 2021-03-06 12:53:45 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:53:45 --> Controller Class Initialized
INFO - 2021-03-06 12:53:45 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:53:45 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:53:45 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:53:45 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 12:53:45 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:53:45 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 12:53:45 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:53:45 --> Email Class Initialized
INFO - 2021-03-06 12:53:45 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:53:45 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:53:45 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:53:45 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:53:45 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:53:45 --> Helper loaded: form_helper
INFO - 2021-03-06 12:53:45 --> Form Validation Class Initialized
INFO - 2021-03-06 12:53:45 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 12:53:45 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:53:45 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 12:53:45 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 12:53:45 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 12:53:45 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 12:53:45 --> Final output sent to browser
DEBUG - 2021-03-06 12:53:45 --> Total execution time: 0.0349
INFO - 2021-03-06 12:53:45 --> Config Class Initialized
INFO - 2021-03-06 12:53:45 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:53:45 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:53:45 --> Utf8 Class Initialized
INFO - 2021-03-06 12:53:45 --> URI Class Initialized
INFO - 2021-03-06 12:53:45 --> Router Class Initialized
INFO - 2021-03-06 12:53:45 --> Output Class Initialized
INFO - 2021-03-06 12:53:45 --> Security Class Initialized
DEBUG - 2021-03-06 12:53:45 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:53:45 --> Input Class Initialized
INFO - 2021-03-06 12:53:45 --> Language Class Initialized
INFO - 2021-03-06 12:53:45 --> Loader Class Initialized
INFO - 2021-03-06 12:53:45 --> Helper loaded: url_helper
INFO - 2021-03-06 12:53:45 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:53:45 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:53:45 --> Database Driver Class Initialized
INFO - 2021-03-06 12:53:45 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:53:45 --> Controller Class Initialized
DEBUG - 2021-03-06 12:53:45 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:53:45 --> Email Class Initialized
INFO - 2021-03-06 12:53:45 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:53:45 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:53:45 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:53:45 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:53:45 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:53:45 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:53:45 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:53:45 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 12:53:45 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 12:53:45 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:53:46 --> Config Class Initialized
INFO - 2021-03-06 12:53:46 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:53:46 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:53:46 --> Utf8 Class Initialized
INFO - 2021-03-06 12:53:46 --> URI Class Initialized
INFO - 2021-03-06 12:53:46 --> Router Class Initialized
INFO - 2021-03-06 12:53:46 --> Output Class Initialized
INFO - 2021-03-06 12:53:46 --> Security Class Initialized
DEBUG - 2021-03-06 12:53:46 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:53:46 --> Input Class Initialized
INFO - 2021-03-06 12:53:46 --> Language Class Initialized
INFO - 2021-03-06 12:53:46 --> Loader Class Initialized
INFO - 2021-03-06 12:53:46 --> Helper loaded: url_helper
INFO - 2021-03-06 12:53:46 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:53:46 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:53:46 --> Database Driver Class Initialized
INFO - 2021-03-06 12:53:46 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:53:46 --> Controller Class Initialized
INFO - 2021-03-06 12:53:46 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:53:46 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:53:46 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:53:46 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 12:53:46 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:53:46 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 12:53:46 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:53:46 --> Email Class Initialized
INFO - 2021-03-06 12:53:46 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:53:46 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:53:46 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:53:46 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:53:46 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:53:46 --> Helper loaded: form_helper
INFO - 2021-03-06 12:53:46 --> Form Validation Class Initialized
INFO - 2021-03-06 12:53:46 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 12:53:46 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:53:46 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 12:53:46 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 12:53:46 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 12:53:46 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 12:53:46 --> Final output sent to browser
DEBUG - 2021-03-06 12:53:46 --> Total execution time: 0.0071
INFO - 2021-03-06 12:53:47 --> Config Class Initialized
INFO - 2021-03-06 12:53:47 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:53:47 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:53:47 --> Utf8 Class Initialized
INFO - 2021-03-06 12:53:47 --> URI Class Initialized
INFO - 2021-03-06 12:53:47 --> Router Class Initialized
INFO - 2021-03-06 12:53:47 --> Output Class Initialized
INFO - 2021-03-06 12:53:47 --> Security Class Initialized
DEBUG - 2021-03-06 12:53:47 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:53:47 --> Input Class Initialized
INFO - 2021-03-06 12:53:47 --> Language Class Initialized
INFO - 2021-03-06 12:53:47 --> Loader Class Initialized
INFO - 2021-03-06 12:53:47 --> Helper loaded: url_helper
INFO - 2021-03-06 12:53:47 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:53:47 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:53:47 --> Database Driver Class Initialized
INFO - 2021-03-06 12:53:47 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:53:47 --> Controller Class Initialized
INFO - 2021-03-06 12:53:47 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:53:47 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:53:47 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:53:47 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 12:53:47 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:53:47 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 12:53:47 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:53:47 --> Email Class Initialized
INFO - 2021-03-06 12:53:47 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:53:47 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:53:47 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:53:47 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:53:47 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:53:47 --> Helper loaded: form_helper
INFO - 2021-03-06 12:53:47 --> Form Validation Class Initialized
INFO - 2021-03-06 12:53:47 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 12:53:47 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:53:47 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 12:53:47 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 12:53:47 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 12:53:47 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 12:53:47 --> Final output sent to browser
DEBUG - 2021-03-06 12:53:47 --> Total execution time: 0.0073
INFO - 2021-03-06 12:53:47 --> Config Class Initialized
INFO - 2021-03-06 12:53:47 --> Hooks Class Initialized
DEBUG - 2021-03-06 12:53:47 --> UTF-8 Support Enabled
INFO - 2021-03-06 12:53:47 --> Utf8 Class Initialized
INFO - 2021-03-06 12:53:47 --> URI Class Initialized
DEBUG - 2021-03-06 12:53:47 --> No URI present. Default controller set.
INFO - 2021-03-06 12:53:47 --> Router Class Initialized
INFO - 2021-03-06 12:53:47 --> Output Class Initialized
INFO - 2021-03-06 12:53:47 --> Security Class Initialized
DEBUG - 2021-03-06 12:53:47 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 12:53:47 --> Input Class Initialized
INFO - 2021-03-06 12:53:47 --> Language Class Initialized
INFO - 2021-03-06 12:53:47 --> Loader Class Initialized
INFO - 2021-03-06 12:53:47 --> Helper loaded: url_helper
INFO - 2021-03-06 12:53:47 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 12:53:47 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 12:53:47 --> Database Driver Class Initialized
INFO - 2021-03-06 12:53:47 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 12:53:47 --> Controller Class Initialized
INFO - 2021-03-06 12:53:47 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 12:53:47 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 12:53:47 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 12:53:47 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 12:53:47 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 12:53:47 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 12:53:47 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 12:53:47 --> Email Class Initialized
INFO - 2021-03-06 12:53:47 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 12:53:47 --> Helper loaded: cookie_helper
INFO - 2021-03-06 12:53:47 --> Helper loaded: language_helper
DEBUG - 2021-03-06 12:53:47 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:53:47 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 12:53:47 --> Helper loaded: form_helper
INFO - 2021-03-06 12:53:47 --> Form Validation Class Initialized
INFO - 2021-03-06 12:53:47 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 12:53:47 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 12:53:47 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 12:53:47 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 12:53:47 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 12:53:47 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 12:53:47 --> Final output sent to browser
DEBUG - 2021-03-06 12:53:47 --> Total execution time: 0.0072
INFO - 2021-03-06 13:09:06 --> Config Class Initialized
INFO - 2021-03-06 13:09:06 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:09:06 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:09:06 --> Utf8 Class Initialized
INFO - 2021-03-06 13:09:06 --> URI Class Initialized
DEBUG - 2021-03-06 13:09:06 --> No URI present. Default controller set.
INFO - 2021-03-06 13:09:06 --> Router Class Initialized
INFO - 2021-03-06 13:09:06 --> Output Class Initialized
INFO - 2021-03-06 13:09:06 --> Security Class Initialized
DEBUG - 2021-03-06 13:09:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:09:06 --> Input Class Initialized
INFO - 2021-03-06 13:09:06 --> Language Class Initialized
INFO - 2021-03-06 13:09:06 --> Loader Class Initialized
INFO - 2021-03-06 13:09:06 --> Helper loaded: url_helper
INFO - 2021-03-06 13:09:06 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:09:06 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:09:06 --> Database Driver Class Initialized
INFO - 2021-03-06 13:09:06 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:09:06 --> Controller Class Initialized
INFO - 2021-03-06 13:09:06 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:09:06 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:09:06 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 13:09:06 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 13:09:06 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:09:06 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 13:09:06 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:09:06 --> Email Class Initialized
INFO - 2021-03-06 13:09:06 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:09:06 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:09:06 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:09:06 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:09:06 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:09:06 --> Helper loaded: form_helper
INFO - 2021-03-06 13:09:06 --> Form Validation Class Initialized
INFO - 2021-03-06 13:09:06 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 13:09:06 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:09:06 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 13:09:06 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 13:09:06 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 13:09:06 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 13:09:06 --> Final output sent to browser
DEBUG - 2021-03-06 13:09:06 --> Total execution time: 0.0218
INFO - 2021-03-06 13:53:14 --> Config Class Initialized
INFO - 2021-03-06 13:53:14 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:53:14 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:53:14 --> Utf8 Class Initialized
INFO - 2021-03-06 13:53:14 --> URI Class Initialized
INFO - 2021-03-06 13:53:14 --> Router Class Initialized
INFO - 2021-03-06 13:53:14 --> Output Class Initialized
INFO - 2021-03-06 13:53:14 --> Security Class Initialized
DEBUG - 2021-03-06 13:53:14 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:53:14 --> Input Class Initialized
INFO - 2021-03-06 13:53:14 --> Language Class Initialized
INFO - 2021-03-06 13:53:14 --> Loader Class Initialized
INFO - 2021-03-06 13:53:14 --> Helper loaded: url_helper
INFO - 2021-03-06 13:53:14 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:53:14 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:53:14 --> Database Driver Class Initialized
INFO - 2021-03-06 13:53:14 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:53:14 --> Controller Class Initialized
INFO - 2021-03-06 13:53:14 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:53:14 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:53:14 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 13:53:14 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 13:53:14 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:53:14 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 13:53:14 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:53:14 --> Email Class Initialized
INFO - 2021-03-06 13:53:14 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:53:14 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:53:14 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:53:14 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:53:14 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:53:14 --> Helper loaded: form_helper
INFO - 2021-03-06 13:53:14 --> Form Validation Class Initialized
INFO - 2021-03-06 13:53:14 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 13:53:14 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:53:14 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 13:53:14 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 13:53:14 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 13:53:14 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 13:53:14 --> Final output sent to browser
DEBUG - 2021-03-06 13:53:14 --> Total execution time: 0.0072
INFO - 2021-03-06 13:53:19 --> Config Class Initialized
INFO - 2021-03-06 13:53:19 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:53:19 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:53:19 --> Utf8 Class Initialized
INFO - 2021-03-06 13:53:19 --> URI Class Initialized
INFO - 2021-03-06 13:53:19 --> Router Class Initialized
INFO - 2021-03-06 13:53:19 --> Output Class Initialized
INFO - 2021-03-06 13:53:19 --> Security Class Initialized
DEBUG - 2021-03-06 13:53:19 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:53:19 --> Input Class Initialized
INFO - 2021-03-06 13:53:19 --> Language Class Initialized
INFO - 2021-03-06 13:53:19 --> Loader Class Initialized
INFO - 2021-03-06 13:53:19 --> Helper loaded: url_helper
INFO - 2021-03-06 13:53:19 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:53:19 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:53:19 --> Database Driver Class Initialized
INFO - 2021-03-06 13:53:19 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:53:19 --> Controller Class Initialized
INFO - 2021-03-06 13:53:19 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:53:19 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:53:19 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 13:53:19 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 13:53:19 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:53:19 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 13:53:19 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:53:19 --> Email Class Initialized
INFO - 2021-03-06 13:53:19 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:53:19 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:53:19 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:53:19 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:53:19 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:53:19 --> Helper loaded: form_helper
INFO - 2021-03-06 13:53:19 --> Form Validation Class Initialized
INFO - 2021-03-06 13:53:19 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 13:53:19 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:53:19 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 13:53:19 --> Helper loaded: date_helper
INFO - 2021-03-06 13:53:19 --> Config Class Initialized
INFO - 2021-03-06 13:53:19 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:53:19 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:53:19 --> Utf8 Class Initialized
INFO - 2021-03-06 13:53:19 --> URI Class Initialized
INFO - 2021-03-06 13:53:19 --> Router Class Initialized
INFO - 2021-03-06 13:53:19 --> Output Class Initialized
INFO - 2021-03-06 13:53:19 --> Security Class Initialized
DEBUG - 2021-03-06 13:53:19 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:53:19 --> Input Class Initialized
INFO - 2021-03-06 13:53:19 --> Language Class Initialized
INFO - 2021-03-06 13:53:19 --> Loader Class Initialized
INFO - 2021-03-06 13:53:19 --> Helper loaded: url_helper
INFO - 2021-03-06 13:53:19 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:53:19 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:53:19 --> Database Driver Class Initialized
INFO - 2021-03-06 13:53:19 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:53:19 --> Controller Class Initialized
INFO - 2021-03-06 13:53:19 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:53:19 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:53:19 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 13:53:19 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 13:53:19 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:53:19 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 13:53:19 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:53:19 --> Email Class Initialized
INFO - 2021-03-06 13:53:19 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:53:19 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:53:19 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:53:19 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:53:19 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:53:19 --> Helper loaded: form_helper
INFO - 2021-03-06 13:53:19 --> Form Validation Class Initialized
INFO - 2021-03-06 13:53:19 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 13:53:19 --> matri prov
ERROR - 2021-03-06 13:53:19 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '2199'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 13:53:19 --> usu osep
ERROR - 2021-03-06 13:53:19 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '686'
INFO - 2021-03-06 13:53:19 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 13:53:19 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 13:53:19 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 13:53:19 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 13:53:19 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 13:53:19 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 13:53:19 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 13:53:19 --> Final output sent to browser
DEBUG - 2021-03-06 13:53:19 --> Total execution time: 0.0109
INFO - 2021-03-06 13:53:22 --> Config Class Initialized
INFO - 2021-03-06 13:53:22 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:53:22 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:53:22 --> Utf8 Class Initialized
INFO - 2021-03-06 13:53:22 --> URI Class Initialized
INFO - 2021-03-06 13:53:22 --> Router Class Initialized
INFO - 2021-03-06 13:53:22 --> Output Class Initialized
INFO - 2021-03-06 13:53:22 --> Security Class Initialized
DEBUG - 2021-03-06 13:53:22 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:53:22 --> Input Class Initialized
INFO - 2021-03-06 13:53:22 --> Language Class Initialized
INFO - 2021-03-06 13:53:22 --> Loader Class Initialized
INFO - 2021-03-06 13:53:22 --> Helper loaded: url_helper
INFO - 2021-03-06 13:53:22 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:53:22 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:53:22 --> Database Driver Class Initialized
INFO - 2021-03-06 13:53:22 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:53:22 --> Controller Class Initialized
DEBUG - 2021-03-06 13:53:22 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:53:22 --> Email Class Initialized
INFO - 2021-03-06 13:53:22 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:53:22 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:53:22 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:53:22 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:53:22 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:53:22 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:53:22 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:53:22 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 13:53:22 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 13:53:22 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:53:22 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 13:53:22 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:53:22 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 13:53:22 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 13:53:22 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 13:53:22 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 13:53:22 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 13:53:22 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 13:53:22 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 13:53:22 --> Final output sent to browser
DEBUG - 2021-03-06 13:53:22 --> Total execution time: 0.0085
INFO - 2021-03-06 13:53:23 --> Config Class Initialized
INFO - 2021-03-06 13:53:23 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:53:23 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:53:23 --> Utf8 Class Initialized
INFO - 2021-03-06 13:53:23 --> URI Class Initialized
INFO - 2021-03-06 13:53:23 --> Router Class Initialized
INFO - 2021-03-06 13:53:23 --> Output Class Initialized
INFO - 2021-03-06 13:53:23 --> Security Class Initialized
DEBUG - 2021-03-06 13:53:23 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:53:23 --> Input Class Initialized
INFO - 2021-03-06 13:53:23 --> Language Class Initialized
INFO - 2021-03-06 13:53:23 --> Loader Class Initialized
INFO - 2021-03-06 13:53:23 --> Helper loaded: url_helper
INFO - 2021-03-06 13:53:23 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:53:23 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:53:23 --> Database Driver Class Initialized
INFO - 2021-03-06 13:53:23 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:53:23 --> Controller Class Initialized
DEBUG - 2021-03-06 13:53:23 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:53:23 --> Email Class Initialized
INFO - 2021-03-06 13:53:23 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:53:23 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:53:23 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:53:23 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:53:23 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:53:23 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:53:23 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:53:23 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 13:53:23 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 13:53:23 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:53:23 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 13:53:23 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:53:29 --> Config Class Initialized
INFO - 2021-03-06 13:53:29 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:53:29 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:53:29 --> Utf8 Class Initialized
INFO - 2021-03-06 13:53:29 --> URI Class Initialized
INFO - 2021-03-06 13:53:29 --> Router Class Initialized
INFO - 2021-03-06 13:53:29 --> Output Class Initialized
INFO - 2021-03-06 13:53:29 --> Security Class Initialized
DEBUG - 2021-03-06 13:53:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:53:29 --> Input Class Initialized
INFO - 2021-03-06 13:53:29 --> Language Class Initialized
INFO - 2021-03-06 13:53:29 --> Loader Class Initialized
INFO - 2021-03-06 13:53:29 --> Helper loaded: url_helper
INFO - 2021-03-06 13:53:29 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:53:29 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:53:29 --> Database Driver Class Initialized
INFO - 2021-03-06 13:53:29 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:53:29 --> Controller Class Initialized
DEBUG - 2021-03-06 13:53:29 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:53:29 --> Email Class Initialized
INFO - 2021-03-06 13:53:29 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:53:29 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:53:29 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:53:29 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:53:29 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:53:29 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:53:29 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:53:29 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 13:53:29 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 13:53:29 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:53:29 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 13:53:29 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:53:38 --> Config Class Initialized
INFO - 2021-03-06 13:53:38 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:53:38 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:53:38 --> Utf8 Class Initialized
INFO - 2021-03-06 13:53:38 --> URI Class Initialized
INFO - 2021-03-06 13:53:38 --> Router Class Initialized
INFO - 2021-03-06 13:53:38 --> Output Class Initialized
INFO - 2021-03-06 13:53:38 --> Security Class Initialized
DEBUG - 2021-03-06 13:53:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:53:38 --> Input Class Initialized
INFO - 2021-03-06 13:53:38 --> Language Class Initialized
INFO - 2021-03-06 13:53:38 --> Loader Class Initialized
INFO - 2021-03-06 13:53:38 --> Helper loaded: url_helper
INFO - 2021-03-06 13:53:38 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:53:38 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:53:38 --> Database Driver Class Initialized
INFO - 2021-03-06 13:53:38 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:53:38 --> Controller Class Initialized
DEBUG - 2021-03-06 13:53:38 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:53:38 --> Email Class Initialized
INFO - 2021-03-06 13:53:38 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:53:38 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:53:38 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:53:38 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:53:38 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:53:38 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:53:38 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:53:38 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 13:53:38 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 13:53:38 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:53:38 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 13:53:38 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:53:40 --> Config Class Initialized
INFO - 2021-03-06 13:53:40 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:53:40 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:53:40 --> Utf8 Class Initialized
INFO - 2021-03-06 13:53:40 --> URI Class Initialized
INFO - 2021-03-06 13:53:40 --> Router Class Initialized
INFO - 2021-03-06 13:53:40 --> Output Class Initialized
INFO - 2021-03-06 13:53:40 --> Security Class Initialized
DEBUG - 2021-03-06 13:53:40 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:53:40 --> Input Class Initialized
INFO - 2021-03-06 13:53:40 --> Language Class Initialized
INFO - 2021-03-06 13:53:40 --> Loader Class Initialized
INFO - 2021-03-06 13:53:40 --> Helper loaded: url_helper
INFO - 2021-03-06 13:53:40 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:53:40 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:53:40 --> Database Driver Class Initialized
INFO - 2021-03-06 13:53:40 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:53:40 --> Controller Class Initialized
DEBUG - 2021-03-06 13:53:40 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:53:40 --> Email Class Initialized
INFO - 2021-03-06 13:53:40 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:53:40 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:53:40 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:53:40 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:53:40 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:53:40 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_b4.php
INFO - 2021-03-06 13:53:40 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 13:53:40 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 13:53:40 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 13:53:40 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_js.php
INFO - 2021-03-06 13:53:40 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 13:53:40 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 13:53:40 --> Final output sent to browser
DEBUG - 2021-03-06 13:53:40 --> Total execution time: 0.0090
INFO - 2021-03-06 13:53:40 --> Config Class Initialized
INFO - 2021-03-06 13:53:40 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:53:40 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:53:40 --> Utf8 Class Initialized
INFO - 2021-03-06 13:53:40 --> URI Class Initialized
INFO - 2021-03-06 13:53:40 --> Router Class Initialized
INFO - 2021-03-06 13:53:40 --> Output Class Initialized
INFO - 2021-03-06 13:53:40 --> Security Class Initialized
DEBUG - 2021-03-06 13:53:40 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:53:40 --> Input Class Initialized
INFO - 2021-03-06 13:53:40 --> Language Class Initialized
INFO - 2021-03-06 13:53:40 --> Loader Class Initialized
INFO - 2021-03-06 13:53:40 --> Helper loaded: url_helper
INFO - 2021-03-06 13:53:40 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:53:40 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:53:40 --> Database Driver Class Initialized
INFO - 2021-03-06 13:53:40 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:53:40 --> Controller Class Initialized
DEBUG - 2021-03-06 13:53:40 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:53:40 --> Email Class Initialized
INFO - 2021-03-06 13:53:40 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:53:40 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:53:40 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:53:40 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:53:40 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 13:53:40 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:53:55 --> Config Class Initialized
INFO - 2021-03-06 13:53:55 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:53:55 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:53:55 --> Utf8 Class Initialized
INFO - 2021-03-06 13:53:55 --> URI Class Initialized
INFO - 2021-03-06 13:53:55 --> Router Class Initialized
INFO - 2021-03-06 13:53:55 --> Output Class Initialized
INFO - 2021-03-06 13:53:55 --> Security Class Initialized
DEBUG - 2021-03-06 13:53:55 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:53:55 --> Input Class Initialized
INFO - 2021-03-06 13:53:55 --> Language Class Initialized
INFO - 2021-03-06 13:53:55 --> Loader Class Initialized
INFO - 2021-03-06 13:53:55 --> Helper loaded: url_helper
INFO - 2021-03-06 13:53:55 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:53:55 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:53:55 --> Database Driver Class Initialized
INFO - 2021-03-06 13:53:55 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:53:55 --> Controller Class Initialized
DEBUG - 2021-03-06 13:53:55 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:53:55 --> Email Class Initialized
INFO - 2021-03-06 13:53:55 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:53:55 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:53:55 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:53:55 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:53:55 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:53:55 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:53:55 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:53:55 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:53:55 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 13:53:55 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:53:55 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 13:53:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 13:53:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 13:53:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 13:53:55 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 13:53:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 13:53:55 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 13:53:55 --> Final output sent to browser
DEBUG - 2021-03-06 13:53:55 --> Total execution time: 0.0082
INFO - 2021-03-06 13:53:56 --> Config Class Initialized
INFO - 2021-03-06 13:53:56 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:53:56 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:53:56 --> Utf8 Class Initialized
INFO - 2021-03-06 13:53:56 --> URI Class Initialized
INFO - 2021-03-06 13:53:56 --> Router Class Initialized
INFO - 2021-03-06 13:53:56 --> Output Class Initialized
INFO - 2021-03-06 13:53:56 --> Security Class Initialized
DEBUG - 2021-03-06 13:53:56 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:53:56 --> Input Class Initialized
INFO - 2021-03-06 13:53:56 --> Language Class Initialized
INFO - 2021-03-06 13:53:56 --> Loader Class Initialized
INFO - 2021-03-06 13:53:56 --> Helper loaded: url_helper
INFO - 2021-03-06 13:53:56 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:53:56 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:53:56 --> Database Driver Class Initialized
INFO - 2021-03-06 13:53:56 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:53:56 --> Controller Class Initialized
DEBUG - 2021-03-06 13:53:56 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:53:56 --> Email Class Initialized
INFO - 2021-03-06 13:53:56 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:53:56 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:53:56 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:53:56 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:53:56 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:53:56 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:53:56 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:53:56 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:53:56 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 13:53:56 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:54:07 --> Config Class Initialized
INFO - 2021-03-06 13:54:07 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:54:07 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:54:07 --> Utf8 Class Initialized
INFO - 2021-03-06 13:54:07 --> URI Class Initialized
INFO - 2021-03-06 13:54:07 --> Router Class Initialized
INFO - 2021-03-06 13:54:07 --> Output Class Initialized
INFO - 2021-03-06 13:54:07 --> Security Class Initialized
DEBUG - 2021-03-06 13:54:07 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:54:07 --> Input Class Initialized
INFO - 2021-03-06 13:54:07 --> Language Class Initialized
INFO - 2021-03-06 13:54:07 --> Loader Class Initialized
INFO - 2021-03-06 13:54:07 --> Helper loaded: url_helper
INFO - 2021-03-06 13:54:07 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:54:07 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:54:07 --> Database Driver Class Initialized
INFO - 2021-03-06 13:54:07 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:54:07 --> Controller Class Initialized
DEBUG - 2021-03-06 13:54:07 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:54:07 --> Email Class Initialized
INFO - 2021-03-06 13:54:07 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:54:07 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:54:07 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:54:07 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:54:07 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:54:07 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:54:07 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:54:07 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:54:07 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 13:54:07 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:54:10 --> Config Class Initialized
INFO - 2021-03-06 13:54:10 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:54:10 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:54:10 --> Utf8 Class Initialized
INFO - 2021-03-06 13:54:10 --> URI Class Initialized
INFO - 2021-03-06 13:54:10 --> Router Class Initialized
INFO - 2021-03-06 13:54:10 --> Output Class Initialized
INFO - 2021-03-06 13:54:10 --> Security Class Initialized
DEBUG - 2021-03-06 13:54:10 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:54:10 --> Input Class Initialized
INFO - 2021-03-06 13:54:10 --> Language Class Initialized
INFO - 2021-03-06 13:54:10 --> Loader Class Initialized
INFO - 2021-03-06 13:54:10 --> Helper loaded: url_helper
INFO - 2021-03-06 13:54:10 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:54:10 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:54:10 --> Database Driver Class Initialized
INFO - 2021-03-06 13:54:10 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:54:10 --> Controller Class Initialized
DEBUG - 2021-03-06 13:54:10 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:54:10 --> Email Class Initialized
INFO - 2021-03-06 13:54:10 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:54:10 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:54:10 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:54:10 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:54:10 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:54:10 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:54:10 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:54:10 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:54:10 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 13:54:10 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:54:12 --> Config Class Initialized
INFO - 2021-03-06 13:54:12 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:54:12 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:54:12 --> Utf8 Class Initialized
INFO - 2021-03-06 13:54:12 --> URI Class Initialized
INFO - 2021-03-06 13:54:12 --> Router Class Initialized
INFO - 2021-03-06 13:54:12 --> Output Class Initialized
INFO - 2021-03-06 13:54:12 --> Security Class Initialized
DEBUG - 2021-03-06 13:54:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:54:12 --> Input Class Initialized
INFO - 2021-03-06 13:54:12 --> Language Class Initialized
INFO - 2021-03-06 13:54:12 --> Loader Class Initialized
INFO - 2021-03-06 13:54:12 --> Helper loaded: url_helper
INFO - 2021-03-06 13:54:12 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:54:12 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:54:12 --> Database Driver Class Initialized
INFO - 2021-03-06 13:54:12 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:54:12 --> Controller Class Initialized
DEBUG - 2021-03-06 13:54:12 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:54:12 --> Email Class Initialized
INFO - 2021-03-06 13:54:12 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:54:12 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:54:12 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:54:12 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:54:12 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:54:12 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:54:12 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:54:12 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:54:12 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 13:54:12 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:54:12 --> Config Class Initialized
INFO - 2021-03-06 13:54:12 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:54:12 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:54:12 --> Utf8 Class Initialized
INFO - 2021-03-06 13:54:12 --> URI Class Initialized
INFO - 2021-03-06 13:54:12 --> Router Class Initialized
INFO - 2021-03-06 13:54:12 --> Output Class Initialized
INFO - 2021-03-06 13:54:12 --> Security Class Initialized
DEBUG - 2021-03-06 13:54:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:54:12 --> Input Class Initialized
INFO - 2021-03-06 13:54:12 --> Language Class Initialized
INFO - 2021-03-06 13:54:12 --> Loader Class Initialized
INFO - 2021-03-06 13:54:12 --> Helper loaded: url_helper
INFO - 2021-03-06 13:54:12 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:54:12 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:54:12 --> Database Driver Class Initialized
INFO - 2021-03-06 13:54:12 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:54:12 --> Controller Class Initialized
DEBUG - 2021-03-06 13:54:12 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:54:12 --> Email Class Initialized
INFO - 2021-03-06 13:54:12 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:54:12 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:54:12 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:54:12 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:54:12 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:54:12 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:54:12 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:54:12 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:54:12 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 13:54:12 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:54:23 --> Config Class Initialized
INFO - 2021-03-06 13:54:23 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:54:23 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:54:23 --> Utf8 Class Initialized
INFO - 2021-03-06 13:54:23 --> URI Class Initialized
INFO - 2021-03-06 13:54:23 --> Router Class Initialized
INFO - 2021-03-06 13:54:23 --> Output Class Initialized
INFO - 2021-03-06 13:54:23 --> Security Class Initialized
DEBUG - 2021-03-06 13:54:23 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:54:23 --> Input Class Initialized
INFO - 2021-03-06 13:54:23 --> Language Class Initialized
INFO - 2021-03-06 13:54:23 --> Loader Class Initialized
INFO - 2021-03-06 13:54:23 --> Helper loaded: url_helper
INFO - 2021-03-06 13:54:23 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:54:23 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:54:23 --> Database Driver Class Initialized
INFO - 2021-03-06 13:54:23 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:54:23 --> Controller Class Initialized
DEBUG - 2021-03-06 13:54:23 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:54:23 --> Email Class Initialized
INFO - 2021-03-06 13:54:23 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:54:23 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:54:23 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:54:23 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:54:23 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:54:23 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:54:23 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:54:23 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:54:23 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 13:54:23 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:54:40 --> Config Class Initialized
INFO - 2021-03-06 13:54:40 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:54:40 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:54:40 --> Utf8 Class Initialized
INFO - 2021-03-06 13:54:40 --> URI Class Initialized
INFO - 2021-03-06 13:54:40 --> Router Class Initialized
INFO - 2021-03-06 13:54:40 --> Output Class Initialized
INFO - 2021-03-06 13:54:40 --> Security Class Initialized
DEBUG - 2021-03-06 13:54:40 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:54:40 --> Input Class Initialized
INFO - 2021-03-06 13:54:40 --> Language Class Initialized
INFO - 2021-03-06 13:54:40 --> Loader Class Initialized
INFO - 2021-03-06 13:54:40 --> Helper loaded: url_helper
INFO - 2021-03-06 13:54:40 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:54:40 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:54:40 --> Database Driver Class Initialized
INFO - 2021-03-06 13:54:40 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:54:40 --> Controller Class Initialized
DEBUG - 2021-03-06 13:54:40 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:54:40 --> Email Class Initialized
INFO - 2021-03-06 13:54:40 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:54:40 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:54:40 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:54:40 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:54:40 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:54:40 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:54:40 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:54:40 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:54:40 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 13:54:40 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 13:54:40 --> resu factu
ERROR - 2021-03-06 13:54:40 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '12'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2224'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 13:54:40 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 13:54:40 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 13:54:40 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 13:54:40 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 13:54:40 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 13:54:40 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 13:54:40 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 13:54:40 --> Final output sent to browser
DEBUG - 2021-03-06 13:54:40 --> Total execution time: 0.0316
INFO - 2021-03-06 13:54:43 --> Config Class Initialized
INFO - 2021-03-06 13:54:43 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:54:43 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:54:43 --> Utf8 Class Initialized
INFO - 2021-03-06 13:54:43 --> URI Class Initialized
INFO - 2021-03-06 13:54:43 --> Router Class Initialized
INFO - 2021-03-06 13:54:43 --> Output Class Initialized
INFO - 2021-03-06 13:54:43 --> Security Class Initialized
DEBUG - 2021-03-06 13:54:43 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:54:43 --> Input Class Initialized
INFO - 2021-03-06 13:54:43 --> Language Class Initialized
INFO - 2021-03-06 13:54:43 --> Loader Class Initialized
INFO - 2021-03-06 13:54:43 --> Helper loaded: url_helper
INFO - 2021-03-06 13:54:43 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:54:43 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:54:43 --> Database Driver Class Initialized
INFO - 2021-03-06 13:54:43 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:54:43 --> Controller Class Initialized
DEBUG - 2021-03-06 13:54:43 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:54:43 --> Email Class Initialized
INFO - 2021-03-06 13:54:43 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:54:43 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:54:43 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:54:43 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:54:43 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:54:43 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:54:43 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:54:43 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:54:43 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 13:54:43 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 13:54:43 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 13:54:43 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '12'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2224'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 13:54:55 --> Config Class Initialized
INFO - 2021-03-06 13:54:55 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:54:55 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:54:55 --> Utf8 Class Initialized
INFO - 2021-03-06 13:54:55 --> URI Class Initialized
INFO - 2021-03-06 13:54:55 --> Router Class Initialized
INFO - 2021-03-06 13:54:55 --> Output Class Initialized
INFO - 2021-03-06 13:54:55 --> Security Class Initialized
DEBUG - 2021-03-06 13:54:55 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:54:55 --> Input Class Initialized
INFO - 2021-03-06 13:54:55 --> Language Class Initialized
INFO - 2021-03-06 13:54:55 --> Loader Class Initialized
INFO - 2021-03-06 13:54:55 --> Helper loaded: url_helper
INFO - 2021-03-06 13:54:55 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:54:55 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:54:55 --> Database Driver Class Initialized
INFO - 2021-03-06 13:54:55 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:54:55 --> Controller Class Initialized
DEBUG - 2021-03-06 13:54:55 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:54:55 --> Email Class Initialized
INFO - 2021-03-06 13:54:55 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:54:55 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:54:55 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:54:55 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:54:55 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:54:55 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:54:55 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:54:55 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:54:55 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 13:54:55 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:54:55 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 13:54:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 13:54:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 13:54:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 13:54:55 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 13:54:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 13:54:55 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 13:54:55 --> Final output sent to browser
DEBUG - 2021-03-06 13:54:55 --> Total execution time: 0.0079
INFO - 2021-03-06 13:54:56 --> Config Class Initialized
INFO - 2021-03-06 13:54:56 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:54:56 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:54:56 --> Utf8 Class Initialized
INFO - 2021-03-06 13:54:56 --> URI Class Initialized
INFO - 2021-03-06 13:54:56 --> Router Class Initialized
INFO - 2021-03-06 13:54:56 --> Output Class Initialized
INFO - 2021-03-06 13:54:56 --> Security Class Initialized
DEBUG - 2021-03-06 13:54:56 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:54:56 --> Input Class Initialized
INFO - 2021-03-06 13:54:56 --> Language Class Initialized
INFO - 2021-03-06 13:54:56 --> Loader Class Initialized
INFO - 2021-03-06 13:54:56 --> Helper loaded: url_helper
INFO - 2021-03-06 13:54:56 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:54:56 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:54:56 --> Database Driver Class Initialized
INFO - 2021-03-06 13:54:56 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:54:56 --> Controller Class Initialized
DEBUG - 2021-03-06 13:54:56 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:54:56 --> Email Class Initialized
INFO - 2021-03-06 13:54:56 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:54:56 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:54:56 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:54:56 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:54:56 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:54:56 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:54:56 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:54:56 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 13:54:56 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 13:54:56 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:58:27 --> Config Class Initialized
INFO - 2021-03-06 13:58:27 --> Hooks Class Initialized
DEBUG - 2021-03-06 13:58:27 --> UTF-8 Support Enabled
INFO - 2021-03-06 13:58:27 --> Utf8 Class Initialized
INFO - 2021-03-06 13:58:27 --> URI Class Initialized
DEBUG - 2021-03-06 13:58:27 --> No URI present. Default controller set.
INFO - 2021-03-06 13:58:27 --> Router Class Initialized
INFO - 2021-03-06 13:58:27 --> Output Class Initialized
INFO - 2021-03-06 13:58:27 --> Security Class Initialized
DEBUG - 2021-03-06 13:58:27 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 13:58:27 --> Input Class Initialized
INFO - 2021-03-06 13:58:27 --> Language Class Initialized
INFO - 2021-03-06 13:58:27 --> Loader Class Initialized
INFO - 2021-03-06 13:58:27 --> Helper loaded: url_helper
INFO - 2021-03-06 13:58:27 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 13:58:27 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 13:58:27 --> Database Driver Class Initialized
INFO - 2021-03-06 13:58:27 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 13:58:27 --> Controller Class Initialized
INFO - 2021-03-06 13:58:27 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 13:58:27 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 13:58:27 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 13:58:27 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 13:58:27 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 13:58:27 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 13:58:27 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 13:58:27 --> Email Class Initialized
INFO - 2021-03-06 13:58:27 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 13:58:27 --> Helper loaded: cookie_helper
INFO - 2021-03-06 13:58:27 --> Helper loaded: language_helper
DEBUG - 2021-03-06 13:58:27 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:58:27 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 13:58:27 --> Helper loaded: form_helper
INFO - 2021-03-06 13:58:27 --> Form Validation Class Initialized
INFO - 2021-03-06 13:58:27 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 13:58:27 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 13:58:27 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 13:58:27 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 13:58:27 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 13:58:27 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 13:58:27 --> Final output sent to browser
DEBUG - 2021-03-06 13:58:27 --> Total execution time: 0.0074
INFO - 2021-03-06 14:04:37 --> Config Class Initialized
INFO - 2021-03-06 14:04:37 --> Hooks Class Initialized
DEBUG - 2021-03-06 14:04:37 --> UTF-8 Support Enabled
INFO - 2021-03-06 14:04:37 --> Utf8 Class Initialized
INFO - 2021-03-06 14:04:37 --> URI Class Initialized
INFO - 2021-03-06 14:04:37 --> Router Class Initialized
INFO - 2021-03-06 14:04:37 --> Output Class Initialized
INFO - 2021-03-06 14:04:37 --> Security Class Initialized
DEBUG - 2021-03-06 14:04:37 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 14:04:37 --> Input Class Initialized
INFO - 2021-03-06 14:04:37 --> Language Class Initialized
INFO - 2021-03-06 14:04:37 --> Loader Class Initialized
INFO - 2021-03-06 14:04:37 --> Helper loaded: url_helper
INFO - 2021-03-06 14:04:37 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 14:04:37 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 14:04:37 --> Database Driver Class Initialized
INFO - 2021-03-06 14:04:37 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 14:04:37 --> Controller Class Initialized
DEBUG - 2021-03-06 14:04:37 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 14:04:37 --> Email Class Initialized
INFO - 2021-03-06 14:04:37 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 14:04:37 --> Helper loaded: cookie_helper
INFO - 2021-03-06 14:04:37 --> Helper loaded: language_helper
DEBUG - 2021-03-06 14:04:37 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 14:04:37 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 14:04:37 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 14:04:37 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 14:04:37 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 14:04:37 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 14:04:37 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 14:05:07 --> Config Class Initialized
INFO - 2021-03-06 14:05:07 --> Hooks Class Initialized
DEBUG - 2021-03-06 14:05:07 --> UTF-8 Support Enabled
INFO - 2021-03-06 14:05:07 --> Utf8 Class Initialized
INFO - 2021-03-06 14:05:07 --> URI Class Initialized
INFO - 2021-03-06 14:05:07 --> Router Class Initialized
INFO - 2021-03-06 14:05:07 --> Output Class Initialized
INFO - 2021-03-06 14:05:07 --> Security Class Initialized
DEBUG - 2021-03-06 14:05:07 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 14:05:07 --> Input Class Initialized
INFO - 2021-03-06 14:05:07 --> Language Class Initialized
INFO - 2021-03-06 14:05:07 --> Loader Class Initialized
INFO - 2021-03-06 14:05:07 --> Helper loaded: url_helper
INFO - 2021-03-06 14:05:07 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 14:05:07 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 14:05:07 --> Database Driver Class Initialized
INFO - 2021-03-06 14:05:07 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 14:05:07 --> Controller Class Initialized
DEBUG - 2021-03-06 14:05:07 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 14:05:07 --> Email Class Initialized
INFO - 2021-03-06 14:05:07 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 14:05:07 --> Helper loaded: cookie_helper
INFO - 2021-03-06 14:05:07 --> Helper loaded: language_helper
DEBUG - 2021-03-06 14:05:07 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 14:05:07 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 14:05:07 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 14:05:07 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 14:05:07 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 14:05:07 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 14:05:07 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 14:05:07 --> resu factu
ERROR - 2021-03-06 14:05:07 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '1'
AND `Anio_Fac` = '2021'
AND `IDObraSocial` = '140'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2224'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 14:05:07 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 14:05:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 14:05:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 14:05:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 14:05:07 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 14:05:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 14:05:07 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 14:05:07 --> Final output sent to browser
DEBUG - 2021-03-06 14:05:07 --> Total execution time: 0.0279
INFO - 2021-03-06 14:05:08 --> Config Class Initialized
INFO - 2021-03-06 14:05:08 --> Hooks Class Initialized
DEBUG - 2021-03-06 14:05:08 --> UTF-8 Support Enabled
INFO - 2021-03-06 14:05:08 --> Utf8 Class Initialized
INFO - 2021-03-06 14:05:08 --> URI Class Initialized
INFO - 2021-03-06 14:05:08 --> Router Class Initialized
INFO - 2021-03-06 14:05:08 --> Output Class Initialized
INFO - 2021-03-06 14:05:08 --> Security Class Initialized
DEBUG - 2021-03-06 14:05:08 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 14:05:08 --> Input Class Initialized
INFO - 2021-03-06 14:05:08 --> Language Class Initialized
INFO - 2021-03-06 14:05:08 --> Loader Class Initialized
INFO - 2021-03-06 14:05:08 --> Helper loaded: url_helper
INFO - 2021-03-06 14:05:08 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 14:05:08 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 14:05:08 --> Database Driver Class Initialized
INFO - 2021-03-06 14:05:08 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 14:05:08 --> Controller Class Initialized
DEBUG - 2021-03-06 14:05:08 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 14:05:08 --> Email Class Initialized
INFO - 2021-03-06 14:05:08 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 14:05:08 --> Helper loaded: cookie_helper
INFO - 2021-03-06 14:05:08 --> Helper loaded: language_helper
DEBUG - 2021-03-06 14:05:08 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 14:05:08 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 14:05:08 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 14:05:08 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 14:05:08 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 14:05:08 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 14:05:08 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 14:05:08 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 14:05:08 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '1'
AND `Anio_Fac` = '2021'
AND `IDObraSocial` = '140'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2224'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 15:01:28 --> Config Class Initialized
INFO - 2021-03-06 15:01:28 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:01:28 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:01:28 --> Utf8 Class Initialized
INFO - 2021-03-06 15:01:28 --> URI Class Initialized
INFO - 2021-03-06 15:01:28 --> Router Class Initialized
INFO - 2021-03-06 15:01:28 --> Output Class Initialized
INFO - 2021-03-06 15:01:28 --> Security Class Initialized
DEBUG - 2021-03-06 15:01:28 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:01:28 --> Input Class Initialized
INFO - 2021-03-06 15:01:28 --> Language Class Initialized
INFO - 2021-03-06 15:01:28 --> Loader Class Initialized
INFO - 2021-03-06 15:01:28 --> Helper loaded: url_helper
INFO - 2021-03-06 15:01:28 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:01:28 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:01:28 --> Database Driver Class Initialized
INFO - 2021-03-06 15:01:28 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:01:28 --> Controller Class Initialized
DEBUG - 2021-03-06 15:01:28 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:01:28 --> Email Class Initialized
INFO - 2021-03-06 15:01:28 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:01:28 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:01:28 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:01:28 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:28 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:01:28 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:01:28 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:01:28 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:01:28 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:01:28 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:01:28 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:01:28 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:01:28 --> Config Class Initialized
INFO - 2021-03-06 15:01:28 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:01:28 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:01:28 --> Utf8 Class Initialized
INFO - 2021-03-06 15:01:28 --> URI Class Initialized
INFO - 2021-03-06 15:01:28 --> Router Class Initialized
INFO - 2021-03-06 15:01:28 --> Output Class Initialized
INFO - 2021-03-06 15:01:28 --> Security Class Initialized
DEBUG - 2021-03-06 15:01:28 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:01:28 --> Input Class Initialized
INFO - 2021-03-06 15:01:28 --> Language Class Initialized
INFO - 2021-03-06 15:01:28 --> Loader Class Initialized
INFO - 2021-03-06 15:01:28 --> Helper loaded: url_helper
INFO - 2021-03-06 15:01:28 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:01:28 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:01:28 --> Database Driver Class Initialized
INFO - 2021-03-06 15:01:28 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:01:28 --> Controller Class Initialized
INFO - 2021-03-06 15:01:28 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:01:28 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:01:28 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:01:28 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:01:28 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:01:28 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:01:28 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:01:28 --> Email Class Initialized
INFO - 2021-03-06 15:01:28 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:01:28 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:01:28 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:01:28 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:28 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:01:28 --> Helper loaded: form_helper
INFO - 2021-03-06 15:01:28 --> Form Validation Class Initialized
INFO - 2021-03-06 15:01:28 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 15:01:28 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:28 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 15:01:28 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 15:01:28 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 15:01:28 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 15:01:28 --> Final output sent to browser
DEBUG - 2021-03-06 15:01:28 --> Total execution time: 0.0074
INFO - 2021-03-06 15:01:34 --> Config Class Initialized
INFO - 2021-03-06 15:01:34 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:01:34 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:01:34 --> Utf8 Class Initialized
INFO - 2021-03-06 15:01:34 --> URI Class Initialized
INFO - 2021-03-06 15:01:34 --> Router Class Initialized
INFO - 2021-03-06 15:01:34 --> Output Class Initialized
INFO - 2021-03-06 15:01:34 --> Security Class Initialized
DEBUG - 2021-03-06 15:01:34 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:01:34 --> Input Class Initialized
INFO - 2021-03-06 15:01:34 --> Language Class Initialized
INFO - 2021-03-06 15:01:34 --> Loader Class Initialized
INFO - 2021-03-06 15:01:34 --> Helper loaded: url_helper
INFO - 2021-03-06 15:01:34 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:01:34 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:01:34 --> Database Driver Class Initialized
INFO - 2021-03-06 15:01:34 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:01:34 --> Controller Class Initialized
INFO - 2021-03-06 15:01:34 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:01:34 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:01:34 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:01:34 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:01:34 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:01:34 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:01:34 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:01:34 --> Email Class Initialized
INFO - 2021-03-06 15:01:34 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:01:34 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:01:34 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:01:34 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:34 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:01:34 --> Helper loaded: form_helper
INFO - 2021-03-06 15:01:34 --> Form Validation Class Initialized
INFO - 2021-03-06 15:01:34 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 15:01:34 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:34 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 15:01:34 --> Helper loaded: date_helper
INFO - 2021-03-06 15:01:34 --> Config Class Initialized
INFO - 2021-03-06 15:01:34 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:01:34 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:01:34 --> Utf8 Class Initialized
INFO - 2021-03-06 15:01:34 --> URI Class Initialized
INFO - 2021-03-06 15:01:34 --> Router Class Initialized
INFO - 2021-03-06 15:01:34 --> Output Class Initialized
INFO - 2021-03-06 15:01:34 --> Security Class Initialized
DEBUG - 2021-03-06 15:01:34 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:01:34 --> Input Class Initialized
INFO - 2021-03-06 15:01:34 --> Language Class Initialized
INFO - 2021-03-06 15:01:34 --> Loader Class Initialized
INFO - 2021-03-06 15:01:34 --> Helper loaded: url_helper
INFO - 2021-03-06 15:01:34 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:01:34 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:01:34 --> Database Driver Class Initialized
INFO - 2021-03-06 15:01:34 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:01:34 --> Controller Class Initialized
INFO - 2021-03-06 15:01:34 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:01:34 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:01:34 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:01:34 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:01:34 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:01:34 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:01:34 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:01:34 --> Email Class Initialized
INFO - 2021-03-06 15:01:34 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:01:34 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:01:34 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:01:34 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:34 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:01:34 --> Helper loaded: form_helper
INFO - 2021-03-06 15:01:34 --> Form Validation Class Initialized
INFO - 2021-03-06 15:01:34 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 15:01:34 --> matri prov
ERROR - 2021-03-06 15:01:34 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '2283'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 15:01:34 --> usu osep
ERROR - 2021-03-06 15:01:34 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '2169'
INFO - 2021-03-06 15:01:34 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 15:01:34 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:01:34 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:01:34 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:01:34 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 15:01:34 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:01:34 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:01:34 --> Final output sent to browser
DEBUG - 2021-03-06 15:01:34 --> Total execution time: 0.0099
INFO - 2021-03-06 15:01:37 --> Config Class Initialized
INFO - 2021-03-06 15:01:37 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:01:37 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:01:37 --> Utf8 Class Initialized
INFO - 2021-03-06 15:01:37 --> URI Class Initialized
INFO - 2021-03-06 15:01:37 --> Router Class Initialized
INFO - 2021-03-06 15:01:37 --> Output Class Initialized
INFO - 2021-03-06 15:01:37 --> Security Class Initialized
DEBUG - 2021-03-06 15:01:37 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:01:37 --> Input Class Initialized
INFO - 2021-03-06 15:01:37 --> Language Class Initialized
INFO - 2021-03-06 15:01:37 --> Loader Class Initialized
INFO - 2021-03-06 15:01:37 --> Helper loaded: url_helper
INFO - 2021-03-06 15:01:37 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:01:37 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:01:37 --> Database Driver Class Initialized
INFO - 2021-03-06 15:01:37 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:01:37 --> Controller Class Initialized
DEBUG - 2021-03-06 15:01:37 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:01:37 --> Email Class Initialized
INFO - 2021-03-06 15:01:37 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:01:37 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:01:37 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:01:37 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:37 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:01:37 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:01:37 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:01:37 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:01:37 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:01:37 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:01:37 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:01:37 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:01:37 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 15:01:37 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:01:37 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:01:37 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:01:37 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 15:01:37 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:01:37 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:01:37 --> Final output sent to browser
DEBUG - 2021-03-06 15:01:37 --> Total execution time: 0.0079
INFO - 2021-03-06 15:01:38 --> Config Class Initialized
INFO - 2021-03-06 15:01:38 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:01:38 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:01:38 --> Utf8 Class Initialized
INFO - 2021-03-06 15:01:38 --> URI Class Initialized
INFO - 2021-03-06 15:01:38 --> Router Class Initialized
INFO - 2021-03-06 15:01:38 --> Output Class Initialized
INFO - 2021-03-06 15:01:38 --> Security Class Initialized
DEBUG - 2021-03-06 15:01:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:01:38 --> Input Class Initialized
INFO - 2021-03-06 15:01:38 --> Language Class Initialized
INFO - 2021-03-06 15:01:38 --> Loader Class Initialized
INFO - 2021-03-06 15:01:38 --> Helper loaded: url_helper
INFO - 2021-03-06 15:01:38 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:01:38 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:01:38 --> Database Driver Class Initialized
INFO - 2021-03-06 15:01:38 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:01:38 --> Controller Class Initialized
DEBUG - 2021-03-06 15:01:38 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:01:38 --> Email Class Initialized
INFO - 2021-03-06 15:01:38 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:01:38 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:01:38 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:01:38 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:38 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:01:38 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:01:38 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:01:38 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:01:38 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:01:38 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:01:38 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:01:38 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:01:40 --> Config Class Initialized
INFO - 2021-03-06 15:01:40 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:01:40 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:01:40 --> Utf8 Class Initialized
INFO - 2021-03-06 15:01:40 --> URI Class Initialized
INFO - 2021-03-06 15:01:40 --> Router Class Initialized
INFO - 2021-03-06 15:01:40 --> Output Class Initialized
INFO - 2021-03-06 15:01:40 --> Security Class Initialized
DEBUG - 2021-03-06 15:01:40 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:01:40 --> Input Class Initialized
INFO - 2021-03-06 15:01:40 --> Language Class Initialized
INFO - 2021-03-06 15:01:40 --> Loader Class Initialized
INFO - 2021-03-06 15:01:40 --> Helper loaded: url_helper
INFO - 2021-03-06 15:01:40 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:01:40 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:01:40 --> Database Driver Class Initialized
INFO - 2021-03-06 15:01:40 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:01:40 --> Controller Class Initialized
DEBUG - 2021-03-06 15:01:40 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:01:40 --> Email Class Initialized
INFO - 2021-03-06 15:01:40 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:01:40 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:01:40 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:01:40 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:40 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:01:40 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:01:40 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:01:40 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:01:40 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:01:40 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:01:40 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:01:40 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:01:41 --> Config Class Initialized
INFO - 2021-03-06 15:01:41 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:01:41 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:01:41 --> Utf8 Class Initialized
INFO - 2021-03-06 15:01:41 --> URI Class Initialized
INFO - 2021-03-06 15:01:41 --> Router Class Initialized
INFO - 2021-03-06 15:01:41 --> Output Class Initialized
INFO - 2021-03-06 15:01:41 --> Security Class Initialized
DEBUG - 2021-03-06 15:01:41 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:01:41 --> Input Class Initialized
INFO - 2021-03-06 15:01:41 --> Language Class Initialized
INFO - 2021-03-06 15:01:41 --> Loader Class Initialized
INFO - 2021-03-06 15:01:41 --> Helper loaded: url_helper
INFO - 2021-03-06 15:01:41 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:01:41 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:01:41 --> Database Driver Class Initialized
INFO - 2021-03-06 15:01:41 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:01:41 --> Controller Class Initialized
DEBUG - 2021-03-06 15:01:41 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:01:41 --> Email Class Initialized
INFO - 2021-03-06 15:01:41 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:01:41 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:01:41 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:01:41 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:41 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:01:41 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:01:41 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:01:41 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:01:41 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:01:41 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:01:41 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:01:41 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:01:42 --> Config Class Initialized
INFO - 2021-03-06 15:01:42 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:01:42 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:01:42 --> Utf8 Class Initialized
INFO - 2021-03-06 15:01:42 --> URI Class Initialized
INFO - 2021-03-06 15:01:42 --> Router Class Initialized
INFO - 2021-03-06 15:01:42 --> Output Class Initialized
INFO - 2021-03-06 15:01:42 --> Security Class Initialized
DEBUG - 2021-03-06 15:01:42 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:01:42 --> Input Class Initialized
INFO - 2021-03-06 15:01:42 --> Language Class Initialized
INFO - 2021-03-06 15:01:42 --> Loader Class Initialized
INFO - 2021-03-06 15:01:42 --> Helper loaded: url_helper
INFO - 2021-03-06 15:01:42 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:01:42 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:01:42 --> Database Driver Class Initialized
INFO - 2021-03-06 15:01:42 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:01:42 --> Controller Class Initialized
DEBUG - 2021-03-06 15:01:42 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:01:42 --> Email Class Initialized
INFO - 2021-03-06 15:01:42 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:01:42 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:01:42 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:01:42 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:42 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:01:42 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:01:42 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:01:42 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:01:42 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:01:42 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:01:42 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:01:42 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:01:46 --> Config Class Initialized
INFO - 2021-03-06 15:01:46 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:01:46 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:01:46 --> Utf8 Class Initialized
INFO - 2021-03-06 15:01:46 --> URI Class Initialized
INFO - 2021-03-06 15:01:46 --> Router Class Initialized
INFO - 2021-03-06 15:01:46 --> Output Class Initialized
INFO - 2021-03-06 15:01:46 --> Security Class Initialized
DEBUG - 2021-03-06 15:01:46 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:01:46 --> Input Class Initialized
INFO - 2021-03-06 15:01:46 --> Language Class Initialized
INFO - 2021-03-06 15:01:46 --> Loader Class Initialized
INFO - 2021-03-06 15:01:46 --> Helper loaded: url_helper
INFO - 2021-03-06 15:01:46 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:01:46 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:01:46 --> Database Driver Class Initialized
INFO - 2021-03-06 15:01:46 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:01:46 --> Controller Class Initialized
DEBUG - 2021-03-06 15:01:46 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:01:46 --> Email Class Initialized
INFO - 2021-03-06 15:01:46 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:01:46 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:01:46 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:01:46 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:46 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:01:46 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:01:46 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:01:46 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:01:46 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:01:46 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:01:46 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:01:46 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:01:53 --> Config Class Initialized
INFO - 2021-03-06 15:01:53 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:01:53 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:01:53 --> Utf8 Class Initialized
INFO - 2021-03-06 15:01:53 --> URI Class Initialized
INFO - 2021-03-06 15:01:53 --> Router Class Initialized
INFO - 2021-03-06 15:01:53 --> Output Class Initialized
INFO - 2021-03-06 15:01:53 --> Security Class Initialized
DEBUG - 2021-03-06 15:01:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:01:53 --> Input Class Initialized
INFO - 2021-03-06 15:01:53 --> Language Class Initialized
INFO - 2021-03-06 15:01:53 --> Loader Class Initialized
INFO - 2021-03-06 15:01:53 --> Helper loaded: url_helper
INFO - 2021-03-06 15:01:53 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:01:53 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:01:53 --> Database Driver Class Initialized
INFO - 2021-03-06 15:01:53 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:01:53 --> Controller Class Initialized
DEBUG - 2021-03-06 15:01:53 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:01:53 --> Email Class Initialized
INFO - 2021-03-06 15:01:53 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:01:53 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:01:53 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:01:53 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:53 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:01:53 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:01:53 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:01:53 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:01:53 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:01:53 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:01:53 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:01:53 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:01:53 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_b4.php
INFO - 2021-03-06 15:01:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:01:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:01:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:01:53 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_js.php
INFO - 2021-03-06 15:01:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:01:53 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:01:53 --> Final output sent to browser
DEBUG - 2021-03-06 15:01:53 --> Total execution time: 0.0093
INFO - 2021-03-06 15:01:54 --> Config Class Initialized
INFO - 2021-03-06 15:01:54 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:01:54 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:01:54 --> Utf8 Class Initialized
INFO - 2021-03-06 15:01:54 --> URI Class Initialized
INFO - 2021-03-06 15:01:54 --> Router Class Initialized
INFO - 2021-03-06 15:01:54 --> Output Class Initialized
INFO - 2021-03-06 15:01:54 --> Security Class Initialized
DEBUG - 2021-03-06 15:01:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:01:54 --> Input Class Initialized
INFO - 2021-03-06 15:01:54 --> Language Class Initialized
INFO - 2021-03-06 15:01:54 --> Loader Class Initialized
INFO - 2021-03-06 15:01:54 --> Helper loaded: url_helper
INFO - 2021-03-06 15:01:54 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:01:54 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:01:54 --> Database Driver Class Initialized
INFO - 2021-03-06 15:01:54 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:01:54 --> Controller Class Initialized
DEBUG - 2021-03-06 15:01:54 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:01:54 --> Email Class Initialized
INFO - 2021-03-06 15:01:54 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:01:54 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:01:54 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:01:54 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:01:54 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:01:54 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:01:54 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:01:54 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:01:54 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:01:54 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:01:54 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:01:54 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:02:31 --> Config Class Initialized
INFO - 2021-03-06 15:02:31 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:02:31 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:02:31 --> Utf8 Class Initialized
INFO - 2021-03-06 15:02:31 --> URI Class Initialized
INFO - 2021-03-06 15:02:31 --> Router Class Initialized
INFO - 2021-03-06 15:02:31 --> Output Class Initialized
INFO - 2021-03-06 15:02:31 --> Security Class Initialized
DEBUG - 2021-03-06 15:02:31 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:02:31 --> Input Class Initialized
INFO - 2021-03-06 15:02:31 --> Language Class Initialized
INFO - 2021-03-06 15:02:31 --> Loader Class Initialized
INFO - 2021-03-06 15:02:31 --> Helper loaded: url_helper
INFO - 2021-03-06 15:02:31 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:02:31 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:02:31 --> Database Driver Class Initialized
INFO - 2021-03-06 15:02:31 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:02:31 --> Controller Class Initialized
DEBUG - 2021-03-06 15:02:31 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:02:31 --> Email Class Initialized
INFO - 2021-03-06 15:02:31 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:02:31 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:02:31 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:02:31 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:02:31 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:02:31 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:02:31 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:02:31 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:02:31 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:02:31 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:02:31 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:02:31 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:02:31 --> Final output sent to browser
DEBUG - 2021-03-06 15:02:31 --> Total execution time: 0.0065
INFO - 2021-03-06 15:02:38 --> Config Class Initialized
INFO - 2021-03-06 15:02:38 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:02:38 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:02:38 --> Utf8 Class Initialized
INFO - 2021-03-06 15:02:38 --> URI Class Initialized
INFO - 2021-03-06 15:02:38 --> Router Class Initialized
INFO - 2021-03-06 15:02:38 --> Output Class Initialized
INFO - 2021-03-06 15:02:38 --> Security Class Initialized
DEBUG - 2021-03-06 15:02:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:02:38 --> Input Class Initialized
INFO - 2021-03-06 15:02:38 --> Language Class Initialized
INFO - 2021-03-06 15:02:38 --> Loader Class Initialized
INFO - 2021-03-06 15:02:38 --> Helper loaded: url_helper
INFO - 2021-03-06 15:02:38 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:02:38 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:02:38 --> Database Driver Class Initialized
INFO - 2021-03-06 15:02:38 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:02:38 --> Controller Class Initialized
DEBUG - 2021-03-06 15:02:38 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:02:38 --> Email Class Initialized
INFO - 2021-03-06 15:02:38 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:02:38 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:02:38 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:02:38 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:02:38 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:02:38 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:02:38 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:02:38 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:02:38 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:02:38 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 15:02:38 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nroafiliado`, `cmbo`, `apno`, `nomcodigo`, `nomdescripcion`, `cantidad`, `codigosanatorio`, `sanatorio`, `thonorarios`, `tgastos`, `importecategoria`, `precio`
FROM `Factu_deta`
WHERE `Mes_Fac` = '6'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2643'
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 15:02:38 --> Final output sent to browser
DEBUG - 2021-03-06 15:02:38 --> Total execution time: 0.0070
INFO - 2021-03-06 15:02:54 --> Config Class Initialized
INFO - 2021-03-06 15:02:54 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:02:54 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:02:54 --> Utf8 Class Initialized
INFO - 2021-03-06 15:02:54 --> URI Class Initialized
INFO - 2021-03-06 15:02:54 --> Router Class Initialized
INFO - 2021-03-06 15:02:54 --> Output Class Initialized
INFO - 2021-03-06 15:02:54 --> Security Class Initialized
DEBUG - 2021-03-06 15:02:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:02:54 --> Input Class Initialized
INFO - 2021-03-06 15:02:54 --> Language Class Initialized
INFO - 2021-03-06 15:02:54 --> Loader Class Initialized
INFO - 2021-03-06 15:02:54 --> Helper loaded: url_helper
INFO - 2021-03-06 15:02:54 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:02:54 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:02:54 --> Database Driver Class Initialized
INFO - 2021-03-06 15:02:54 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:02:54 --> Controller Class Initialized
DEBUG - 2021-03-06 15:02:54 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:02:54 --> Email Class Initialized
INFO - 2021-03-06 15:02:54 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:02:54 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:02:54 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:02:54 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:02:54 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:02:54 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:02:54 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:02:54 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:02:54 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:02:54 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 15:02:54 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nroafiliado`, `cmbo`, `apno`, `nomcodigo`, `nomdescripcion`, `cantidad`, `codigosanatorio`, `sanatorio`, `thonorarios`, `tgastos`, `importecategoria`, `precio`
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '2'
AND `CodigoSanatorio` = '47'
AND `IDNroInscripcionEfector` = '2643'
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 15:02:54 --> Final output sent to browser
DEBUG - 2021-03-06 15:02:54 --> Total execution time: 0.0171
INFO - 2021-03-06 15:03:15 --> Config Class Initialized
INFO - 2021-03-06 15:03:15 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:03:15 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:03:15 --> Utf8 Class Initialized
INFO - 2021-03-06 15:03:15 --> URI Class Initialized
DEBUG - 2021-03-06 15:03:15 --> No URI present. Default controller set.
INFO - 2021-03-06 15:03:15 --> Router Class Initialized
INFO - 2021-03-06 15:03:15 --> Output Class Initialized
INFO - 2021-03-06 15:03:15 --> Security Class Initialized
DEBUG - 2021-03-06 15:03:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:03:15 --> Input Class Initialized
INFO - 2021-03-06 15:03:15 --> Language Class Initialized
INFO - 2021-03-06 15:03:15 --> Loader Class Initialized
INFO - 2021-03-06 15:03:15 --> Helper loaded: url_helper
INFO - 2021-03-06 15:03:15 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:03:15 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:03:15 --> Database Driver Class Initialized
INFO - 2021-03-06 15:03:15 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:03:15 --> Controller Class Initialized
INFO - 2021-03-06 15:03:15 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:03:15 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:03:15 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:03:15 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:03:15 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:03:15 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:03:15 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:03:15 --> Email Class Initialized
INFO - 2021-03-06 15:03:15 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:03:15 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:03:15 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:03:15 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:03:15 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:03:15 --> Helper loaded: form_helper
INFO - 2021-03-06 15:03:15 --> Form Validation Class Initialized
INFO - 2021-03-06 15:03:15 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 15:03:15 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:03:15 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 15:03:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 15:03:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 15:03:15 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 15:03:15 --> Final output sent to browser
DEBUG - 2021-03-06 15:03:15 --> Total execution time: 0.0067
INFO - 2021-03-06 15:03:34 --> Config Class Initialized
INFO - 2021-03-06 15:03:34 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:03:34 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:03:34 --> Utf8 Class Initialized
INFO - 2021-03-06 15:03:34 --> URI Class Initialized
DEBUG - 2021-03-06 15:03:34 --> No URI present. Default controller set.
INFO - 2021-03-06 15:03:34 --> Router Class Initialized
INFO - 2021-03-06 15:03:34 --> Output Class Initialized
INFO - 2021-03-06 15:03:34 --> Security Class Initialized
DEBUG - 2021-03-06 15:03:34 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:03:34 --> Input Class Initialized
INFO - 2021-03-06 15:03:34 --> Language Class Initialized
INFO - 2021-03-06 15:03:34 --> Loader Class Initialized
INFO - 2021-03-06 15:03:34 --> Helper loaded: url_helper
INFO - 2021-03-06 15:03:34 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:03:34 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:03:34 --> Database Driver Class Initialized
INFO - 2021-03-06 15:03:34 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:03:34 --> Controller Class Initialized
INFO - 2021-03-06 15:03:34 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:03:34 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:03:34 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:03:34 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:03:34 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:03:34 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:03:34 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:03:34 --> Email Class Initialized
INFO - 2021-03-06 15:03:34 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:03:34 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:03:34 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:03:34 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:03:34 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:03:34 --> Helper loaded: form_helper
INFO - 2021-03-06 15:03:34 --> Form Validation Class Initialized
INFO - 2021-03-06 15:03:34 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 15:03:34 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:03:34 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 15:03:34 --> Helper loaded: date_helper
INFO - 2021-03-06 15:03:35 --> Config Class Initialized
INFO - 2021-03-06 15:03:35 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:03:35 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:03:35 --> Utf8 Class Initialized
INFO - 2021-03-06 15:03:35 --> URI Class Initialized
INFO - 2021-03-06 15:03:35 --> Router Class Initialized
INFO - 2021-03-06 15:03:35 --> Output Class Initialized
INFO - 2021-03-06 15:03:35 --> Security Class Initialized
DEBUG - 2021-03-06 15:03:35 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:03:35 --> Input Class Initialized
INFO - 2021-03-06 15:03:35 --> Language Class Initialized
INFO - 2021-03-06 15:03:35 --> Loader Class Initialized
INFO - 2021-03-06 15:03:35 --> Helper loaded: url_helper
INFO - 2021-03-06 15:03:35 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:03:35 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:03:35 --> Database Driver Class Initialized
INFO - 2021-03-06 15:03:35 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:03:35 --> Controller Class Initialized
INFO - 2021-03-06 15:03:35 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:03:35 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:03:35 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:03:35 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:03:35 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:03:35 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:03:35 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:03:35 --> Email Class Initialized
INFO - 2021-03-06 15:03:35 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:03:35 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:03:35 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:03:35 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:03:35 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:03:35 --> Helper loaded: form_helper
INFO - 2021-03-06 15:03:35 --> Form Validation Class Initialized
INFO - 2021-03-06 15:03:35 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 15:03:35 --> matri prov
ERROR - 2021-03-06 15:03:35 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '2269'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 15:03:35 --> usu osep
ERROR - 2021-03-06 15:03:35 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '2136'
INFO - 2021-03-06 15:03:35 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 15:03:35 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:03:35 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:03:35 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:03:35 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 15:03:35 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:03:35 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:03:35 --> Final output sent to browser
DEBUG - 2021-03-06 15:03:35 --> Total execution time: 0.0143
INFO - 2021-03-06 15:03:41 --> Config Class Initialized
INFO - 2021-03-06 15:03:41 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:03:41 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:03:41 --> Utf8 Class Initialized
INFO - 2021-03-06 15:03:41 --> URI Class Initialized
INFO - 2021-03-06 15:03:41 --> Router Class Initialized
INFO - 2021-03-06 15:03:41 --> Output Class Initialized
INFO - 2021-03-06 15:03:41 --> Security Class Initialized
DEBUG - 2021-03-06 15:03:41 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:03:41 --> Input Class Initialized
INFO - 2021-03-06 15:03:41 --> Language Class Initialized
INFO - 2021-03-06 15:03:41 --> Loader Class Initialized
INFO - 2021-03-06 15:03:41 --> Helper loaded: url_helper
INFO - 2021-03-06 15:03:41 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:03:41 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:03:41 --> Database Driver Class Initialized
INFO - 2021-03-06 15:03:41 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:03:41 --> Controller Class Initialized
DEBUG - 2021-03-06 15:03:41 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:03:41 --> Email Class Initialized
INFO - 2021-03-06 15:03:41 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:03:41 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:03:41 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:03:41 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:03:41 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:03:41 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:03:41 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:03:41 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:03:41 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:03:41 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:03:41 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 15:03:41 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:03:41 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:03:41 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:03:41 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 15:03:41 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:03:41 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:03:41 --> Final output sent to browser
DEBUG - 2021-03-06 15:03:41 --> Total execution time: 0.0085
INFO - 2021-03-06 15:03:41 --> Config Class Initialized
INFO - 2021-03-06 15:03:41 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:03:41 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:03:41 --> Utf8 Class Initialized
INFO - 2021-03-06 15:03:41 --> URI Class Initialized
INFO - 2021-03-06 15:03:41 --> Router Class Initialized
INFO - 2021-03-06 15:03:41 --> Output Class Initialized
INFO - 2021-03-06 15:03:41 --> Security Class Initialized
DEBUG - 2021-03-06 15:03:41 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:03:41 --> Input Class Initialized
INFO - 2021-03-06 15:03:41 --> Language Class Initialized
INFO - 2021-03-06 15:03:41 --> Loader Class Initialized
INFO - 2021-03-06 15:03:41 --> Helper loaded: url_helper
INFO - 2021-03-06 15:03:41 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:03:41 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:03:41 --> Database Driver Class Initialized
INFO - 2021-03-06 15:03:41 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:03:41 --> Controller Class Initialized
DEBUG - 2021-03-06 15:03:41 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:03:41 --> Email Class Initialized
INFO - 2021-03-06 15:03:41 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:03:41 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:03:41 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:03:41 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:03:41 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:03:41 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:03:41 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:03:41 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:03:41 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:03:41 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:03:46 --> Config Class Initialized
INFO - 2021-03-06 15:03:46 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:03:46 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:03:46 --> Utf8 Class Initialized
INFO - 2021-03-06 15:03:46 --> URI Class Initialized
INFO - 2021-03-06 15:03:46 --> Router Class Initialized
INFO - 2021-03-06 15:03:46 --> Output Class Initialized
INFO - 2021-03-06 15:03:46 --> Security Class Initialized
DEBUG - 2021-03-06 15:03:46 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:03:46 --> Input Class Initialized
INFO - 2021-03-06 15:03:46 --> Language Class Initialized
INFO - 2021-03-06 15:03:46 --> Loader Class Initialized
INFO - 2021-03-06 15:03:46 --> Helper loaded: url_helper
INFO - 2021-03-06 15:03:46 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:03:46 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:03:46 --> Database Driver Class Initialized
INFO - 2021-03-06 15:03:46 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:03:46 --> Controller Class Initialized
DEBUG - 2021-03-06 15:03:46 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:03:46 --> Email Class Initialized
INFO - 2021-03-06 15:03:46 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:03:46 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:03:46 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:03:46 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:03:46 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:03:46 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:03:46 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:03:46 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:03:46 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:03:46 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:03:48 --> Config Class Initialized
INFO - 2021-03-06 15:03:48 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:03:48 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:03:48 --> Utf8 Class Initialized
INFO - 2021-03-06 15:03:48 --> URI Class Initialized
INFO - 2021-03-06 15:03:48 --> Router Class Initialized
INFO - 2021-03-06 15:03:48 --> Output Class Initialized
INFO - 2021-03-06 15:03:48 --> Security Class Initialized
DEBUG - 2021-03-06 15:03:48 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:03:48 --> Input Class Initialized
INFO - 2021-03-06 15:03:48 --> Language Class Initialized
INFO - 2021-03-06 15:03:48 --> Loader Class Initialized
INFO - 2021-03-06 15:03:48 --> Helper loaded: url_helper
INFO - 2021-03-06 15:03:48 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:03:48 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:03:48 --> Database Driver Class Initialized
INFO - 2021-03-06 15:03:48 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:03:48 --> Controller Class Initialized
DEBUG - 2021-03-06 15:03:48 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:03:48 --> Email Class Initialized
INFO - 2021-03-06 15:03:48 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:03:48 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:03:48 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:03:48 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:03:48 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:03:48 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:03:48 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:03:48 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:03:48 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:03:48 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:03:53 --> Config Class Initialized
INFO - 2021-03-06 15:03:53 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:03:53 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:03:53 --> Utf8 Class Initialized
INFO - 2021-03-06 15:03:53 --> URI Class Initialized
INFO - 2021-03-06 15:03:53 --> Router Class Initialized
INFO - 2021-03-06 15:03:53 --> Output Class Initialized
INFO - 2021-03-06 15:03:53 --> Security Class Initialized
DEBUG - 2021-03-06 15:03:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:03:53 --> Input Class Initialized
INFO - 2021-03-06 15:03:53 --> Language Class Initialized
INFO - 2021-03-06 15:03:53 --> Loader Class Initialized
INFO - 2021-03-06 15:03:53 --> Helper loaded: url_helper
INFO - 2021-03-06 15:03:53 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:03:53 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:03:53 --> Database Driver Class Initialized
INFO - 2021-03-06 15:03:53 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:03:53 --> Controller Class Initialized
INFO - 2021-03-06 15:03:53 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:03:53 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:03:53 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:03:53 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:03:53 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:03:53 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:03:53 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:03:53 --> Email Class Initialized
INFO - 2021-03-06 15:03:53 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:03:53 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:03:53 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:03:53 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:03:53 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:03:53 --> Helper loaded: form_helper
INFO - 2021-03-06 15:03:53 --> Form Validation Class Initialized
INFO - 2021-03-06 15:03:53 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 15:03:53 --> matri prov
ERROR - 2021-03-06 15:03:53 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '2269'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 15:03:53 --> usu osep
ERROR - 2021-03-06 15:03:53 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '2136'
INFO - 2021-03-06 15:03:53 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 15:03:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:03:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:03:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:03:53 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 15:03:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:03:53 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:03:53 --> Final output sent to browser
DEBUG - 2021-03-06 15:03:53 --> Total execution time: 0.0093
INFO - 2021-03-06 15:03:55 --> Config Class Initialized
INFO - 2021-03-06 15:03:55 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:03:55 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:03:55 --> Utf8 Class Initialized
INFO - 2021-03-06 15:03:55 --> URI Class Initialized
INFO - 2021-03-06 15:03:55 --> Router Class Initialized
INFO - 2021-03-06 15:03:55 --> Output Class Initialized
INFO - 2021-03-06 15:03:55 --> Security Class Initialized
DEBUG - 2021-03-06 15:03:55 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:03:55 --> Input Class Initialized
INFO - 2021-03-06 15:03:55 --> Language Class Initialized
INFO - 2021-03-06 15:03:55 --> Loader Class Initialized
INFO - 2021-03-06 15:03:55 --> Helper loaded: url_helper
INFO - 2021-03-06 15:03:55 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:03:55 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:03:55 --> Database Driver Class Initialized
INFO - 2021-03-06 15:03:55 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:03:55 --> Controller Class Initialized
DEBUG - 2021-03-06 15:03:55 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:03:55 --> Email Class Initialized
INFO - 2021-03-06 15:03:55 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:03:55 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:03:55 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:03:55 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:03:55 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:03:55 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:03:55 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:03:55 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:03:55 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:03:55 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:03:55 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:03:55 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:03:55 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 15:03:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:03:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:03:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:03:55 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 15:03:55 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:03:55 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:03:55 --> Final output sent to browser
DEBUG - 2021-03-06 15:03:55 --> Total execution time: 0.0082
INFO - 2021-03-06 15:03:56 --> Config Class Initialized
INFO - 2021-03-06 15:03:56 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:03:56 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:03:56 --> Utf8 Class Initialized
INFO - 2021-03-06 15:03:56 --> URI Class Initialized
INFO - 2021-03-06 15:03:56 --> Router Class Initialized
INFO - 2021-03-06 15:03:56 --> Output Class Initialized
INFO - 2021-03-06 15:03:56 --> Security Class Initialized
DEBUG - 2021-03-06 15:03:56 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:03:56 --> Input Class Initialized
INFO - 2021-03-06 15:03:56 --> Language Class Initialized
INFO - 2021-03-06 15:03:56 --> Loader Class Initialized
INFO - 2021-03-06 15:03:56 --> Helper loaded: url_helper
INFO - 2021-03-06 15:03:56 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:03:56 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:03:56 --> Database Driver Class Initialized
INFO - 2021-03-06 15:03:56 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:03:56 --> Controller Class Initialized
DEBUG - 2021-03-06 15:03:56 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:03:56 --> Email Class Initialized
INFO - 2021-03-06 15:03:56 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:03:56 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:03:56 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:03:56 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:03:56 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:03:56 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:03:56 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:03:56 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:03:56 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:03:56 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:03:56 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:03:56 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:04:01 --> Config Class Initialized
INFO - 2021-03-06 15:04:01 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:04:01 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:04:01 --> Utf8 Class Initialized
INFO - 2021-03-06 15:04:01 --> URI Class Initialized
INFO - 2021-03-06 15:04:01 --> Router Class Initialized
INFO - 2021-03-06 15:04:01 --> Output Class Initialized
INFO - 2021-03-06 15:04:01 --> Security Class Initialized
DEBUG - 2021-03-06 15:04:01 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:04:01 --> Input Class Initialized
INFO - 2021-03-06 15:04:01 --> Language Class Initialized
INFO - 2021-03-06 15:04:01 --> Loader Class Initialized
INFO - 2021-03-06 15:04:01 --> Helper loaded: url_helper
INFO - 2021-03-06 15:04:01 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:04:01 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:04:01 --> Database Driver Class Initialized
INFO - 2021-03-06 15:04:01 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:04:01 --> Controller Class Initialized
DEBUG - 2021-03-06 15:04:01 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:04:01 --> Email Class Initialized
INFO - 2021-03-06 15:04:01 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:04:01 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:04:01 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:04:01 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:04:01 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:04:01 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:04:01 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:04:01 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:04:01 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:04:01 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:04:01 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:04:01 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:04:15 --> Config Class Initialized
INFO - 2021-03-06 15:04:15 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:04:15 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:04:15 --> Utf8 Class Initialized
INFO - 2021-03-06 15:04:15 --> URI Class Initialized
INFO - 2021-03-06 15:04:15 --> Router Class Initialized
INFO - 2021-03-06 15:04:15 --> Output Class Initialized
INFO - 2021-03-06 15:04:15 --> Security Class Initialized
DEBUG - 2021-03-06 15:04:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:04:15 --> Input Class Initialized
INFO - 2021-03-06 15:04:15 --> Language Class Initialized
INFO - 2021-03-06 15:04:15 --> Loader Class Initialized
INFO - 2021-03-06 15:04:15 --> Helper loaded: url_helper
INFO - 2021-03-06 15:04:15 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:04:15 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:04:15 --> Database Driver Class Initialized
INFO - 2021-03-06 15:04:15 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:04:15 --> Controller Class Initialized
DEBUG - 2021-03-06 15:04:15 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:04:15 --> Email Class Initialized
INFO - 2021-03-06 15:04:15 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:04:15 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:04:15 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:04:15 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:04:15 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:04:15 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:04:15 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:04:15 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:04:15 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:04:15 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:04:15 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:04:15 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:04:15 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_b4.php
INFO - 2021-03-06 15:04:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:04:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:04:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:04:15 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_js.php
INFO - 2021-03-06 15:04:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:04:15 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:04:15 --> Final output sent to browser
DEBUG - 2021-03-06 15:04:15 --> Total execution time: 0.0128
INFO - 2021-03-06 15:04:16 --> Config Class Initialized
INFO - 2021-03-06 15:04:16 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:04:16 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:04:16 --> Utf8 Class Initialized
INFO - 2021-03-06 15:04:16 --> URI Class Initialized
INFO - 2021-03-06 15:04:16 --> Router Class Initialized
INFO - 2021-03-06 15:04:16 --> Output Class Initialized
INFO - 2021-03-06 15:04:16 --> Security Class Initialized
DEBUG - 2021-03-06 15:04:16 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:04:16 --> Input Class Initialized
INFO - 2021-03-06 15:04:16 --> Language Class Initialized
INFO - 2021-03-06 15:04:16 --> Loader Class Initialized
INFO - 2021-03-06 15:04:16 --> Helper loaded: url_helper
INFO - 2021-03-06 15:04:16 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:04:16 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:04:16 --> Database Driver Class Initialized
INFO - 2021-03-06 15:04:16 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:04:16 --> Controller Class Initialized
DEBUG - 2021-03-06 15:04:16 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:04:16 --> Email Class Initialized
INFO - 2021-03-06 15:04:16 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:04:16 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:04:16 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:04:16 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:04:16 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:04:16 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:04:16 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:04:16 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:04:16 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:04:16 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:04:16 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:04:16 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:05:59 --> Config Class Initialized
INFO - 2021-03-06 15:05:59 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:05:59 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:05:59 --> Utf8 Class Initialized
INFO - 2021-03-06 15:05:59 --> URI Class Initialized
INFO - 2021-03-06 15:05:59 --> Router Class Initialized
INFO - 2021-03-06 15:05:59 --> Output Class Initialized
INFO - 2021-03-06 15:05:59 --> Security Class Initialized
DEBUG - 2021-03-06 15:05:59 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:05:59 --> Input Class Initialized
INFO - 2021-03-06 15:05:59 --> Language Class Initialized
INFO - 2021-03-06 15:05:59 --> Loader Class Initialized
INFO - 2021-03-06 15:05:59 --> Helper loaded: url_helper
INFO - 2021-03-06 15:05:59 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:05:59 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:05:59 --> Database Driver Class Initialized
INFO - 2021-03-06 15:05:59 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:05:59 --> Controller Class Initialized
DEBUG - 2021-03-06 15:05:59 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:05:59 --> Email Class Initialized
INFO - 2021-03-06 15:05:59 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:05:59 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:05:59 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:05:59 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:05:59 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:05:59 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:05:59 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:05:59 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:05:59 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:05:59 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:05:59 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:05:59 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:05:59 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 15:05:59 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:05:59 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:05:59 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:05:59 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 15:05:59 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:05:59 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:05:59 --> Final output sent to browser
DEBUG - 2021-03-06 15:05:59 --> Total execution time: 0.0082
INFO - 2021-03-06 15:06:00 --> Config Class Initialized
INFO - 2021-03-06 15:06:00 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:06:00 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:06:00 --> Utf8 Class Initialized
INFO - 2021-03-06 15:06:00 --> URI Class Initialized
INFO - 2021-03-06 15:06:00 --> Router Class Initialized
INFO - 2021-03-06 15:06:00 --> Output Class Initialized
INFO - 2021-03-06 15:06:00 --> Security Class Initialized
DEBUG - 2021-03-06 15:06:00 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:06:00 --> Input Class Initialized
INFO - 2021-03-06 15:06:00 --> Language Class Initialized
INFO - 2021-03-06 15:06:00 --> Loader Class Initialized
INFO - 2021-03-06 15:06:00 --> Helper loaded: url_helper
INFO - 2021-03-06 15:06:00 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:06:00 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:06:00 --> Database Driver Class Initialized
INFO - 2021-03-06 15:06:00 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:06:00 --> Controller Class Initialized
DEBUG - 2021-03-06 15:06:00 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:06:00 --> Email Class Initialized
INFO - 2021-03-06 15:06:00 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:06:00 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:06:00 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:06:00 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:00 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:06:00 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:06:00 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:06:00 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:06:00 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:06:00 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:06:00 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:06:00 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:06:07 --> Config Class Initialized
INFO - 2021-03-06 15:06:07 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:06:07 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:06:07 --> Utf8 Class Initialized
INFO - 2021-03-06 15:06:07 --> URI Class Initialized
INFO - 2021-03-06 15:06:07 --> Router Class Initialized
INFO - 2021-03-06 15:06:07 --> Output Class Initialized
INFO - 2021-03-06 15:06:07 --> Security Class Initialized
DEBUG - 2021-03-06 15:06:07 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:06:07 --> Input Class Initialized
INFO - 2021-03-06 15:06:07 --> Language Class Initialized
INFO - 2021-03-06 15:06:07 --> Loader Class Initialized
INFO - 2021-03-06 15:06:07 --> Helper loaded: url_helper
INFO - 2021-03-06 15:06:07 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:06:07 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:06:07 --> Database Driver Class Initialized
INFO - 2021-03-06 15:06:07 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:06:07 --> Controller Class Initialized
DEBUG - 2021-03-06 15:06:07 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:06:07 --> Email Class Initialized
INFO - 2021-03-06 15:06:07 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:06:07 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:06:07 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:06:07 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:07 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:06:07 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:06:07 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:06:07 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:06:07 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:06:07 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:06:07 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:06:07 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:06:07 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_b4.php
INFO - 2021-03-06 15:06:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:06:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:06:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:06:07 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_js.php
INFO - 2021-03-06 15:06:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:06:07 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:06:07 --> Final output sent to browser
DEBUG - 2021-03-06 15:06:07 --> Total execution time: 0.0094
INFO - 2021-03-06 15:06:08 --> Config Class Initialized
INFO - 2021-03-06 15:06:08 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:06:08 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:06:08 --> Utf8 Class Initialized
INFO - 2021-03-06 15:06:08 --> URI Class Initialized
INFO - 2021-03-06 15:06:08 --> Router Class Initialized
INFO - 2021-03-06 15:06:08 --> Output Class Initialized
INFO - 2021-03-06 15:06:08 --> Security Class Initialized
DEBUG - 2021-03-06 15:06:08 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:06:08 --> Input Class Initialized
INFO - 2021-03-06 15:06:08 --> Language Class Initialized
INFO - 2021-03-06 15:06:08 --> Loader Class Initialized
INFO - 2021-03-06 15:06:08 --> Helper loaded: url_helper
INFO - 2021-03-06 15:06:08 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:06:08 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:06:08 --> Database Driver Class Initialized
INFO - 2021-03-06 15:06:08 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:06:08 --> Controller Class Initialized
DEBUG - 2021-03-06 15:06:08 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:06:08 --> Email Class Initialized
INFO - 2021-03-06 15:06:08 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:06:08 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:06:08 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:06:08 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:08 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:06:08 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:06:08 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:06:08 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:06:08 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:06:08 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:06:08 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:06:08 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:06:16 --> Config Class Initialized
INFO - 2021-03-06 15:06:16 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:06:16 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:06:16 --> Utf8 Class Initialized
INFO - 2021-03-06 15:06:16 --> URI Class Initialized
INFO - 2021-03-06 15:06:16 --> Router Class Initialized
INFO - 2021-03-06 15:06:16 --> Output Class Initialized
INFO - 2021-03-06 15:06:16 --> Security Class Initialized
DEBUG - 2021-03-06 15:06:16 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:06:16 --> Input Class Initialized
INFO - 2021-03-06 15:06:16 --> Language Class Initialized
INFO - 2021-03-06 15:06:16 --> Loader Class Initialized
INFO - 2021-03-06 15:06:16 --> Helper loaded: url_helper
INFO - 2021-03-06 15:06:16 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:06:16 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:06:16 --> Database Driver Class Initialized
INFO - 2021-03-06 15:06:16 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:06:16 --> Controller Class Initialized
INFO - 2021-03-06 15:06:16 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:06:16 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:06:16 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:06:16 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:06:16 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:06:16 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:06:16 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:06:16 --> Email Class Initialized
INFO - 2021-03-06 15:06:16 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:06:16 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:06:16 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:06:16 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:16 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:06:16 --> Helper loaded: form_helper
INFO - 2021-03-06 15:06:16 --> Form Validation Class Initialized
INFO - 2021-03-06 15:06:16 --> Language file loaded: language/english/auth_lang.php
INFO - 2021-03-06 15:06:16 --> Config Class Initialized
INFO - 2021-03-06 15:06:16 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:06:16 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:06:16 --> Utf8 Class Initialized
INFO - 2021-03-06 15:06:16 --> URI Class Initialized
INFO - 2021-03-06 15:06:16 --> Router Class Initialized
INFO - 2021-03-06 15:06:16 --> Output Class Initialized
INFO - 2021-03-06 15:06:16 --> Security Class Initialized
DEBUG - 2021-03-06 15:06:16 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:06:16 --> Input Class Initialized
INFO - 2021-03-06 15:06:16 --> Language Class Initialized
INFO - 2021-03-06 15:06:16 --> Loader Class Initialized
INFO - 2021-03-06 15:06:16 --> Helper loaded: url_helper
INFO - 2021-03-06 15:06:16 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:06:16 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:06:16 --> Database Driver Class Initialized
INFO - 2021-03-06 15:06:16 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:06:16 --> Controller Class Initialized
INFO - 2021-03-06 15:06:16 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:06:16 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:06:16 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:06:16 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:06:16 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:06:16 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:06:16 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:06:16 --> Email Class Initialized
INFO - 2021-03-06 15:06:16 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:06:16 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:06:16 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:06:16 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:16 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:06:16 --> Helper loaded: form_helper
INFO - 2021-03-06 15:06:16 --> Form Validation Class Initialized
INFO - 2021-03-06 15:06:16 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 15:06:16 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:16 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 15:06:16 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 15:06:16 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 15:06:16 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 15:06:16 --> Final output sent to browser
DEBUG - 2021-03-06 15:06:16 --> Total execution time: 0.0071
INFO - 2021-03-06 15:06:23 --> Config Class Initialized
INFO - 2021-03-06 15:06:23 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:06:23 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:06:23 --> Utf8 Class Initialized
INFO - 2021-03-06 15:06:23 --> URI Class Initialized
INFO - 2021-03-06 15:06:23 --> Router Class Initialized
INFO - 2021-03-06 15:06:23 --> Output Class Initialized
INFO - 2021-03-06 15:06:23 --> Security Class Initialized
DEBUG - 2021-03-06 15:06:23 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:06:23 --> Input Class Initialized
INFO - 2021-03-06 15:06:23 --> Language Class Initialized
INFO - 2021-03-06 15:06:23 --> Loader Class Initialized
INFO - 2021-03-06 15:06:23 --> Helper loaded: url_helper
INFO - 2021-03-06 15:06:23 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:06:23 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:06:23 --> Database Driver Class Initialized
INFO - 2021-03-06 15:06:23 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:06:23 --> Controller Class Initialized
DEBUG - 2021-03-06 15:06:23 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:06:23 --> Email Class Initialized
INFO - 2021-03-06 15:06:23 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:06:23 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:06:23 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:06:23 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:23 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:06:23 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:06:23 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:06:23 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:06:23 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:06:23 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 15:06:23 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '11'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '2643'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 15:06:23 --> Final output sent to browser
DEBUG - 2021-03-06 15:06:23 --> Total execution time: 0.0711
INFO - 2021-03-06 15:06:30 --> Config Class Initialized
INFO - 2021-03-06 15:06:30 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:06:30 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:06:30 --> Utf8 Class Initialized
INFO - 2021-03-06 15:06:30 --> URI Class Initialized
INFO - 2021-03-06 15:06:30 --> Router Class Initialized
INFO - 2021-03-06 15:06:30 --> Output Class Initialized
INFO - 2021-03-06 15:06:30 --> Security Class Initialized
DEBUG - 2021-03-06 15:06:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:06:30 --> Input Class Initialized
INFO - 2021-03-06 15:06:30 --> Language Class Initialized
INFO - 2021-03-06 15:06:30 --> Loader Class Initialized
INFO - 2021-03-06 15:06:30 --> Helper loaded: url_helper
INFO - 2021-03-06 15:06:30 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:06:30 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:06:30 --> Database Driver Class Initialized
INFO - 2021-03-06 15:06:30 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:06:30 --> Controller Class Initialized
INFO - 2021-03-06 15:06:30 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:06:30 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:06:30 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:06:30 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:06:30 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:06:30 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:06:30 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:06:30 --> Email Class Initialized
INFO - 2021-03-06 15:06:30 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:06:30 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:06:30 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:06:30 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:30 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:06:30 --> Helper loaded: form_helper
INFO - 2021-03-06 15:06:30 --> Form Validation Class Initialized
INFO - 2021-03-06 15:06:30 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 15:06:30 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:30 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 15:06:31 --> Config Class Initialized
INFO - 2021-03-06 15:06:31 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:06:31 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:06:31 --> Utf8 Class Initialized
INFO - 2021-03-06 15:06:31 --> URI Class Initialized
INFO - 2021-03-06 15:06:31 --> Router Class Initialized
INFO - 2021-03-06 15:06:31 --> Output Class Initialized
INFO - 2021-03-06 15:06:31 --> Security Class Initialized
DEBUG - 2021-03-06 15:06:31 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:06:31 --> Input Class Initialized
INFO - 2021-03-06 15:06:31 --> Language Class Initialized
INFO - 2021-03-06 15:06:31 --> Loader Class Initialized
INFO - 2021-03-06 15:06:31 --> Helper loaded: url_helper
INFO - 2021-03-06 15:06:31 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:06:31 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:06:31 --> Database Driver Class Initialized
INFO - 2021-03-06 15:06:31 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:06:31 --> Controller Class Initialized
INFO - 2021-03-06 15:06:31 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:06:31 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:06:31 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:06:31 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:06:31 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:06:31 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:06:31 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:06:31 --> Email Class Initialized
INFO - 2021-03-06 15:06:31 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:06:31 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:06:31 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:06:31 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:31 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:06:31 --> Helper loaded: form_helper
INFO - 2021-03-06 15:06:31 --> Form Validation Class Initialized
INFO - 2021-03-06 15:06:31 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 15:06:31 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:31 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 15:06:31 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 15:06:31 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 15:06:31 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 15:06:31 --> Final output sent to browser
DEBUG - 2021-03-06 15:06:31 --> Total execution time: 0.0074
INFO - 2021-03-06 15:06:35 --> Config Class Initialized
INFO - 2021-03-06 15:06:35 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:06:35 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:06:35 --> Utf8 Class Initialized
INFO - 2021-03-06 15:06:35 --> URI Class Initialized
INFO - 2021-03-06 15:06:35 --> Router Class Initialized
INFO - 2021-03-06 15:06:35 --> Output Class Initialized
INFO - 2021-03-06 15:06:35 --> Security Class Initialized
DEBUG - 2021-03-06 15:06:35 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:06:35 --> Input Class Initialized
INFO - 2021-03-06 15:06:35 --> Language Class Initialized
INFO - 2021-03-06 15:06:35 --> Loader Class Initialized
INFO - 2021-03-06 15:06:35 --> Helper loaded: url_helper
INFO - 2021-03-06 15:06:35 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:06:35 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:06:35 --> Database Driver Class Initialized
INFO - 2021-03-06 15:06:35 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:06:35 --> Controller Class Initialized
DEBUG - 2021-03-06 15:06:35 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:06:35 --> Email Class Initialized
INFO - 2021-03-06 15:06:35 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:06:35 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:06:35 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:06:35 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:35 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:06:35 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:06:35 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:06:35 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:06:35 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:06:35 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:06:35 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:06:35 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:06:35 --> Final output sent to browser
DEBUG - 2021-03-06 15:06:35 --> Total execution time: 0.0068
INFO - 2021-03-06 15:06:53 --> Config Class Initialized
INFO - 2021-03-06 15:06:53 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:06:53 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:06:53 --> Utf8 Class Initialized
INFO - 2021-03-06 15:06:53 --> URI Class Initialized
INFO - 2021-03-06 15:06:53 --> Router Class Initialized
INFO - 2021-03-06 15:06:53 --> Output Class Initialized
INFO - 2021-03-06 15:06:53 --> Security Class Initialized
DEBUG - 2021-03-06 15:06:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:06:53 --> Input Class Initialized
INFO - 2021-03-06 15:06:53 --> Language Class Initialized
INFO - 2021-03-06 15:06:53 --> Loader Class Initialized
INFO - 2021-03-06 15:06:53 --> Helper loaded: url_helper
INFO - 2021-03-06 15:06:53 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:06:53 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:06:53 --> Database Driver Class Initialized
INFO - 2021-03-06 15:06:53 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:06:53 --> Controller Class Initialized
DEBUG - 2021-03-06 15:06:53 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:06:53 --> Email Class Initialized
INFO - 2021-03-06 15:06:53 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:06:53 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:06:53 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:06:53 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:53 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:06:53 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:06:53 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:06:53 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:06:53 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:06:53 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:06:53 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:06:53 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:06:53 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 15:06:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:06:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:06:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:06:53 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 15:06:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:06:53 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:06:53 --> Final output sent to browser
DEBUG - 2021-03-06 15:06:53 --> Total execution time: 0.0237
INFO - 2021-03-06 15:06:54 --> Config Class Initialized
INFO - 2021-03-06 15:06:54 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:06:54 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:06:54 --> Utf8 Class Initialized
INFO - 2021-03-06 15:06:54 --> URI Class Initialized
INFO - 2021-03-06 15:06:54 --> Router Class Initialized
INFO - 2021-03-06 15:06:54 --> Output Class Initialized
INFO - 2021-03-06 15:06:54 --> Security Class Initialized
DEBUG - 2021-03-06 15:06:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:06:54 --> Input Class Initialized
INFO - 2021-03-06 15:06:54 --> Language Class Initialized
INFO - 2021-03-06 15:06:54 --> Loader Class Initialized
INFO - 2021-03-06 15:06:54 --> Helper loaded: url_helper
INFO - 2021-03-06 15:06:54 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:06:54 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:06:54 --> Database Driver Class Initialized
INFO - 2021-03-06 15:06:54 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:06:54 --> Controller Class Initialized
DEBUG - 2021-03-06 15:06:54 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:06:54 --> Email Class Initialized
INFO - 2021-03-06 15:06:54 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:06:54 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:06:54 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:06:54 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:54 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:06:54 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:06:54 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:06:54 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:06:54 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:06:54 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:06:54 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:06:54 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:06:59 --> Config Class Initialized
INFO - 2021-03-06 15:06:59 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:06:59 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:06:59 --> Utf8 Class Initialized
INFO - 2021-03-06 15:06:59 --> URI Class Initialized
INFO - 2021-03-06 15:06:59 --> Router Class Initialized
INFO - 2021-03-06 15:06:59 --> Output Class Initialized
INFO - 2021-03-06 15:06:59 --> Security Class Initialized
DEBUG - 2021-03-06 15:06:59 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:06:59 --> Input Class Initialized
INFO - 2021-03-06 15:06:59 --> Language Class Initialized
INFO - 2021-03-06 15:06:59 --> Loader Class Initialized
INFO - 2021-03-06 15:06:59 --> Helper loaded: url_helper
INFO - 2021-03-06 15:06:59 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:06:59 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:06:59 --> Database Driver Class Initialized
INFO - 2021-03-06 15:06:59 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:06:59 --> Controller Class Initialized
INFO - 2021-03-06 15:06:59 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:06:59 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:06:59 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:06:59 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:06:59 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:06:59 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:06:59 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:06:59 --> Email Class Initialized
INFO - 2021-03-06 15:06:59 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:06:59 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:06:59 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:06:59 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:59 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:06:59 --> Helper loaded: form_helper
INFO - 2021-03-06 15:06:59 --> Form Validation Class Initialized
INFO - 2021-03-06 15:06:59 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 15:06:59 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:59 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 15:06:59 --> Helper loaded: date_helper
INFO - 2021-03-06 15:06:59 --> Config Class Initialized
INFO - 2021-03-06 15:06:59 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:06:59 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:06:59 --> Utf8 Class Initialized
INFO - 2021-03-06 15:06:59 --> URI Class Initialized
INFO - 2021-03-06 15:06:59 --> Router Class Initialized
INFO - 2021-03-06 15:06:59 --> Output Class Initialized
INFO - 2021-03-06 15:06:59 --> Security Class Initialized
DEBUG - 2021-03-06 15:06:59 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:06:59 --> Input Class Initialized
INFO - 2021-03-06 15:06:59 --> Language Class Initialized
INFO - 2021-03-06 15:06:59 --> Loader Class Initialized
INFO - 2021-03-06 15:06:59 --> Helper loaded: url_helper
INFO - 2021-03-06 15:06:59 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:06:59 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:06:59 --> Database Driver Class Initialized
INFO - 2021-03-06 15:06:59 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:06:59 --> Controller Class Initialized
INFO - 2021-03-06 15:06:59 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:06:59 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:06:59 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:06:59 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:06:59 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:06:59 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:06:59 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:06:59 --> Email Class Initialized
INFO - 2021-03-06 15:06:59 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:06:59 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:06:59 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:06:59 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:06:59 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:06:59 --> Helper loaded: form_helper
INFO - 2021-03-06 15:06:59 --> Form Validation Class Initialized
INFO - 2021-03-06 15:06:59 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 15:06:59 --> matri prov
ERROR - 2021-03-06 15:06:59 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '1058'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 15:06:59 --> usu osep
ERROR - 2021-03-06 15:06:59 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '2240'
INFO - 2021-03-06 15:06:59 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 15:06:59 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:06:59 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:06:59 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:06:59 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 15:06:59 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:06:59 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:06:59 --> Final output sent to browser
DEBUG - 2021-03-06 15:06:59 --> Total execution time: 0.0112
INFO - 2021-03-06 15:07:03 --> Config Class Initialized
INFO - 2021-03-06 15:07:03 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:07:03 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:07:03 --> Utf8 Class Initialized
INFO - 2021-03-06 15:07:03 --> URI Class Initialized
INFO - 2021-03-06 15:07:03 --> Router Class Initialized
INFO - 2021-03-06 15:07:03 --> Output Class Initialized
INFO - 2021-03-06 15:07:03 --> Security Class Initialized
DEBUG - 2021-03-06 15:07:03 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:07:03 --> Input Class Initialized
INFO - 2021-03-06 15:07:03 --> Language Class Initialized
INFO - 2021-03-06 15:07:03 --> Loader Class Initialized
INFO - 2021-03-06 15:07:03 --> Helper loaded: url_helper
INFO - 2021-03-06 15:07:03 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:07:03 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:07:03 --> Database Driver Class Initialized
INFO - 2021-03-06 15:07:03 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:07:03 --> Controller Class Initialized
DEBUG - 2021-03-06 15:07:03 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:07:03 --> Email Class Initialized
INFO - 2021-03-06 15:07:03 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:07:03 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:07:03 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:07:03 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:07:03 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:07:03 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:07:03 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:07:03 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:07:03 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:07:03 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:07:03 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:07:03 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:07:03 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 15:07:03 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:07:03 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:07:03 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:07:03 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 15:07:03 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:07:03 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:07:03 --> Final output sent to browser
DEBUG - 2021-03-06 15:07:03 --> Total execution time: 0.0076
INFO - 2021-03-06 15:07:04 --> Config Class Initialized
INFO - 2021-03-06 15:07:04 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:07:04 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:07:04 --> Utf8 Class Initialized
INFO - 2021-03-06 15:07:04 --> URI Class Initialized
INFO - 2021-03-06 15:07:04 --> Router Class Initialized
INFO - 2021-03-06 15:07:04 --> Output Class Initialized
INFO - 2021-03-06 15:07:04 --> Security Class Initialized
DEBUG - 2021-03-06 15:07:04 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:07:04 --> Input Class Initialized
INFO - 2021-03-06 15:07:04 --> Language Class Initialized
INFO - 2021-03-06 15:07:04 --> Loader Class Initialized
INFO - 2021-03-06 15:07:04 --> Helper loaded: url_helper
INFO - 2021-03-06 15:07:04 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:07:04 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:07:04 --> Database Driver Class Initialized
INFO - 2021-03-06 15:07:04 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:07:04 --> Controller Class Initialized
DEBUG - 2021-03-06 15:07:04 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:07:04 --> Email Class Initialized
INFO - 2021-03-06 15:07:04 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:07:04 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:07:04 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:07:04 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:07:04 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:07:04 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:07:04 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:07:04 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:07:04 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:07:04 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:07:04 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:07:04 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:07:12 --> Config Class Initialized
INFO - 2021-03-06 15:07:12 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:07:12 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:07:12 --> Utf8 Class Initialized
INFO - 2021-03-06 15:07:12 --> URI Class Initialized
INFO - 2021-03-06 15:07:12 --> Router Class Initialized
INFO - 2021-03-06 15:07:12 --> Output Class Initialized
INFO - 2021-03-06 15:07:12 --> Security Class Initialized
DEBUG - 2021-03-06 15:07:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:07:12 --> Input Class Initialized
INFO - 2021-03-06 15:07:12 --> Language Class Initialized
INFO - 2021-03-06 15:07:12 --> Loader Class Initialized
INFO - 2021-03-06 15:07:12 --> Helper loaded: url_helper
INFO - 2021-03-06 15:07:12 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:07:12 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:07:12 --> Database Driver Class Initialized
INFO - 2021-03-06 15:07:12 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:07:12 --> Controller Class Initialized
DEBUG - 2021-03-06 15:07:12 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:07:12 --> Email Class Initialized
INFO - 2021-03-06 15:07:12 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:07:12 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:07:12 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:07:12 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:07:12 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:07:12 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:07:12 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:07:12 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:07:12 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:07:12 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:07:12 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 15:07:12 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:07:12 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:07:12 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:07:12 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 15:07:12 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:07:12 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:07:12 --> Final output sent to browser
DEBUG - 2021-03-06 15:07:12 --> Total execution time: 0.0085
INFO - 2021-03-06 15:07:13 --> Config Class Initialized
INFO - 2021-03-06 15:07:13 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:07:13 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:07:13 --> Utf8 Class Initialized
INFO - 2021-03-06 15:07:13 --> URI Class Initialized
INFO - 2021-03-06 15:07:13 --> Router Class Initialized
INFO - 2021-03-06 15:07:13 --> Output Class Initialized
INFO - 2021-03-06 15:07:13 --> Security Class Initialized
DEBUG - 2021-03-06 15:07:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:07:13 --> Input Class Initialized
INFO - 2021-03-06 15:07:13 --> Language Class Initialized
INFO - 2021-03-06 15:07:13 --> Loader Class Initialized
INFO - 2021-03-06 15:07:13 --> Helper loaded: url_helper
INFO - 2021-03-06 15:07:13 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:07:13 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:07:13 --> Database Driver Class Initialized
INFO - 2021-03-06 15:07:13 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:07:13 --> Controller Class Initialized
DEBUG - 2021-03-06 15:07:13 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:07:13 --> Email Class Initialized
INFO - 2021-03-06 15:07:13 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:07:13 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:07:13 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:07:13 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:07:13 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:07:13 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:07:13 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:07:13 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:07:13 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:07:13 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:07:22 --> Config Class Initialized
INFO - 2021-03-06 15:07:22 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:07:22 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:07:22 --> Utf8 Class Initialized
INFO - 2021-03-06 15:07:22 --> URI Class Initialized
INFO - 2021-03-06 15:07:22 --> Router Class Initialized
INFO - 2021-03-06 15:07:22 --> Output Class Initialized
INFO - 2021-03-06 15:07:22 --> Security Class Initialized
DEBUG - 2021-03-06 15:07:22 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:07:22 --> Input Class Initialized
INFO - 2021-03-06 15:07:22 --> Language Class Initialized
INFO - 2021-03-06 15:07:22 --> Loader Class Initialized
INFO - 2021-03-06 15:07:22 --> Helper loaded: url_helper
INFO - 2021-03-06 15:07:22 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:07:22 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:07:22 --> Database Driver Class Initialized
INFO - 2021-03-06 15:07:22 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:07:22 --> Controller Class Initialized
DEBUG - 2021-03-06 15:07:22 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:07:22 --> Email Class Initialized
INFO - 2021-03-06 15:07:22 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:07:22 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:07:22 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:07:22 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:07:22 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:07:22 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:07:22 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:07:22 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:07:22 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:07:22 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:08:07 --> Config Class Initialized
INFO - 2021-03-06 15:08:07 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:08:07 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:08:07 --> Utf8 Class Initialized
INFO - 2021-03-06 15:08:07 --> URI Class Initialized
INFO - 2021-03-06 15:08:07 --> Router Class Initialized
INFO - 2021-03-06 15:08:07 --> Output Class Initialized
INFO - 2021-03-06 15:08:07 --> Security Class Initialized
DEBUG - 2021-03-06 15:08:07 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:08:07 --> Input Class Initialized
INFO - 2021-03-06 15:08:07 --> Language Class Initialized
INFO - 2021-03-06 15:08:07 --> Loader Class Initialized
INFO - 2021-03-06 15:08:07 --> Helper loaded: url_helper
INFO - 2021-03-06 15:08:07 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:08:07 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:08:07 --> Database Driver Class Initialized
INFO - 2021-03-06 15:08:07 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:08:07 --> Controller Class Initialized
DEBUG - 2021-03-06 15:08:07 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:08:07 --> Email Class Initialized
INFO - 2021-03-06 15:08:07 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:08:07 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:08:07 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:08:07 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:08:07 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:08:07 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:08:07 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:08:07 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:08:07 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:08:07 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 15:08:07 --> resu factu
ERROR - 2021-03-06 15:08:07 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '12'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '297'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 15:08:07 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 15:08:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:08:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:08:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:08:07 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 15:08:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:08:07 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:08:07 --> Final output sent to browser
DEBUG - 2021-03-06 15:08:07 --> Total execution time: 0.0335
INFO - 2021-03-06 15:08:11 --> Config Class Initialized
INFO - 2021-03-06 15:08:11 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:08:11 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:08:11 --> Utf8 Class Initialized
INFO - 2021-03-06 15:08:11 --> URI Class Initialized
INFO - 2021-03-06 15:08:11 --> Router Class Initialized
INFO - 2021-03-06 15:08:11 --> Output Class Initialized
INFO - 2021-03-06 15:08:11 --> Security Class Initialized
DEBUG - 2021-03-06 15:08:11 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:08:11 --> Input Class Initialized
INFO - 2021-03-06 15:08:11 --> Language Class Initialized
INFO - 2021-03-06 15:08:11 --> Loader Class Initialized
INFO - 2021-03-06 15:08:11 --> Helper loaded: url_helper
INFO - 2021-03-06 15:08:11 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:08:11 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:08:11 --> Database Driver Class Initialized
INFO - 2021-03-06 15:08:11 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:08:11 --> Controller Class Initialized
DEBUG - 2021-03-06 15:08:11 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:08:11 --> Email Class Initialized
INFO - 2021-03-06 15:08:11 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:08:11 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:08:11 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:08:11 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:08:11 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:08:11 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:08:11 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:08:11 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:08:11 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:08:11 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 15:08:11 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 15:08:11 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '12'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '327'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '297'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 15:08:47 --> Config Class Initialized
INFO - 2021-03-06 15:08:47 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:08:47 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:08:47 --> Utf8 Class Initialized
INFO - 2021-03-06 15:08:47 --> URI Class Initialized
INFO - 2021-03-06 15:08:47 --> Router Class Initialized
INFO - 2021-03-06 15:08:47 --> Output Class Initialized
INFO - 2021-03-06 15:08:47 --> Security Class Initialized
DEBUG - 2021-03-06 15:08:47 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:08:47 --> Input Class Initialized
INFO - 2021-03-06 15:08:47 --> Language Class Initialized
INFO - 2021-03-06 15:08:47 --> Loader Class Initialized
INFO - 2021-03-06 15:08:47 --> Helper loaded: url_helper
INFO - 2021-03-06 15:08:47 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:08:47 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:08:47 --> Database Driver Class Initialized
INFO - 2021-03-06 15:08:47 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:08:47 --> Controller Class Initialized
DEBUG - 2021-03-06 15:08:47 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:08:47 --> Email Class Initialized
INFO - 2021-03-06 15:08:47 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:08:47 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:08:47 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:08:47 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:08:47 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:08:47 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:08:47 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:08:47 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:08:47 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:08:47 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:08:47 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 15:08:47 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:08:47 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:08:47 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:08:47 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 15:08:47 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:08:47 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:08:47 --> Final output sent to browser
DEBUG - 2021-03-06 15:08:47 --> Total execution time: 0.0084
INFO - 2021-03-06 15:08:48 --> Config Class Initialized
INFO - 2021-03-06 15:08:48 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:08:48 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:08:48 --> Utf8 Class Initialized
INFO - 2021-03-06 15:08:48 --> URI Class Initialized
INFO - 2021-03-06 15:08:48 --> Router Class Initialized
INFO - 2021-03-06 15:08:48 --> Output Class Initialized
INFO - 2021-03-06 15:08:48 --> Security Class Initialized
DEBUG - 2021-03-06 15:08:48 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:08:48 --> Input Class Initialized
INFO - 2021-03-06 15:08:48 --> Language Class Initialized
INFO - 2021-03-06 15:08:48 --> Loader Class Initialized
INFO - 2021-03-06 15:08:48 --> Helper loaded: url_helper
INFO - 2021-03-06 15:08:48 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:08:48 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:08:48 --> Database Driver Class Initialized
INFO - 2021-03-06 15:08:48 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:08:48 --> Controller Class Initialized
DEBUG - 2021-03-06 15:08:48 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:08:48 --> Email Class Initialized
INFO - 2021-03-06 15:08:48 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:08:48 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:08:48 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:08:48 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:08:48 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:08:48 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:08:48 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:08:48 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:08:48 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 15:08:48 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:08:51 --> Config Class Initialized
INFO - 2021-03-06 15:08:51 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:08:51 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:08:51 --> Utf8 Class Initialized
INFO - 2021-03-06 15:08:51 --> URI Class Initialized
INFO - 2021-03-06 15:08:51 --> Router Class Initialized
INFO - 2021-03-06 15:08:51 --> Output Class Initialized
INFO - 2021-03-06 15:08:51 --> Security Class Initialized
DEBUG - 2021-03-06 15:08:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:08:51 --> Input Class Initialized
INFO - 2021-03-06 15:08:51 --> Language Class Initialized
INFO - 2021-03-06 15:08:51 --> Loader Class Initialized
INFO - 2021-03-06 15:08:51 --> Helper loaded: url_helper
INFO - 2021-03-06 15:08:51 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:08:51 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:08:51 --> Database Driver Class Initialized
INFO - 2021-03-06 15:08:51 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:08:51 --> Controller Class Initialized
DEBUG - 2021-03-06 15:08:51 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:08:51 --> Email Class Initialized
INFO - 2021-03-06 15:08:51 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:08:51 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:08:51 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:08:51 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:08:51 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:08:51 --> Final output sent to browser
DEBUG - 2021-03-06 15:08:51 --> Total execution time: 0.0083
INFO - 2021-03-06 15:08:51 --> Config Class Initialized
INFO - 2021-03-06 15:08:51 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:08:51 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:08:51 --> Utf8 Class Initialized
INFO - 2021-03-06 15:08:51 --> URI Class Initialized
INFO - 2021-03-06 15:08:51 --> Router Class Initialized
INFO - 2021-03-06 15:08:51 --> Output Class Initialized
INFO - 2021-03-06 15:08:51 --> Security Class Initialized
DEBUG - 2021-03-06 15:08:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:08:51 --> Input Class Initialized
INFO - 2021-03-06 15:08:51 --> Language Class Initialized
INFO - 2021-03-06 15:08:51 --> Loader Class Initialized
INFO - 2021-03-06 15:08:51 --> Helper loaded: url_helper
INFO - 2021-03-06 15:08:51 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:08:51 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:08:51 --> Database Driver Class Initialized
INFO - 2021-03-06 15:08:51 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:08:51 --> Controller Class Initialized
INFO - 2021-03-06 15:08:51 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:08:51 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:08:51 --> Email Class Initialized
INFO - 2021-03-06 15:08:51 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:08:51 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:08:51 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:08:51 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:08:51 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:08:51 --> Helper loaded: form_helper
INFO - 2021-03-06 15:08:51 --> Form Validation Class Initialized
INFO - 2021-03-06 15:08:51 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 15:08:51 --> matri prov
ERROR - 2021-03-06 15:08:51 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '1058'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 15:08:51 --> usu osep
ERROR - 2021-03-06 15:08:51 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '2240'
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:08:51 --> Final output sent to browser
DEBUG - 2021-03-06 15:08:51 --> Total execution time: 0.0158
INFO - 2021-03-06 15:08:51 --> Config Class Initialized
INFO - 2021-03-06 15:08:51 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:08:51 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:08:51 --> Utf8 Class Initialized
INFO - 2021-03-06 15:08:51 --> URI Class Initialized
INFO - 2021-03-06 15:08:51 --> Router Class Initialized
INFO - 2021-03-06 15:08:51 --> Output Class Initialized
INFO - 2021-03-06 15:08:51 --> Security Class Initialized
DEBUG - 2021-03-06 15:08:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:08:51 --> Input Class Initialized
INFO - 2021-03-06 15:08:51 --> Language Class Initialized
INFO - 2021-03-06 15:08:51 --> Loader Class Initialized
INFO - 2021-03-06 15:08:51 --> Helper loaded: url_helper
INFO - 2021-03-06 15:08:51 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:08:51 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:08:51 --> Database Driver Class Initialized
INFO - 2021-03-06 15:08:51 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:08:51 --> Controller Class Initialized
INFO - 2021-03-06 15:08:51 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:08:51 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:08:51 --> Email Class Initialized
INFO - 2021-03-06 15:08:51 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:08:51 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:08:51 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:08:51 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:08:51 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:08:51 --> Helper loaded: form_helper
INFO - 2021-03-06 15:08:51 --> Form Validation Class Initialized
INFO - 2021-03-06 15:08:51 --> Language file loaded: language/english/auth_lang.php
INFO - 2021-03-06 15:08:51 --> Config Class Initialized
INFO - 2021-03-06 15:08:51 --> Hooks Class Initialized
DEBUG - 2021-03-06 15:08:51 --> UTF-8 Support Enabled
INFO - 2021-03-06 15:08:51 --> Utf8 Class Initialized
INFO - 2021-03-06 15:08:51 --> URI Class Initialized
INFO - 2021-03-06 15:08:51 --> Router Class Initialized
INFO - 2021-03-06 15:08:51 --> Output Class Initialized
INFO - 2021-03-06 15:08:51 --> Security Class Initialized
DEBUG - 2021-03-06 15:08:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 15:08:51 --> Input Class Initialized
INFO - 2021-03-06 15:08:51 --> Language Class Initialized
INFO - 2021-03-06 15:08:51 --> Loader Class Initialized
INFO - 2021-03-06 15:08:51 --> Helper loaded: url_helper
INFO - 2021-03-06 15:08:51 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 15:08:51 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 15:08:51 --> Database Driver Class Initialized
INFO - 2021-03-06 15:08:51 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 15:08:51 --> Controller Class Initialized
INFO - 2021-03-06 15:08:51 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 15:08:51 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 15:08:51 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 15:08:51 --> Email Class Initialized
INFO - 2021-03-06 15:08:51 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 15:08:51 --> Helper loaded: cookie_helper
INFO - 2021-03-06 15:08:51 --> Helper loaded: language_helper
DEBUG - 2021-03-06 15:08:51 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 15:08:51 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 15:08:51 --> Helper loaded: form_helper
INFO - 2021-03-06 15:08:51 --> Form Validation Class Initialized
INFO - 2021-03-06 15:08:51 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 15:08:51 --> matri prov
ERROR - 2021-03-06 15:08:51 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '1058'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 15:08:51 --> usu osep
ERROR - 2021-03-06 15:08:51 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '2240'
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 15:08:51 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 15:08:51 --> Final output sent to browser
DEBUG - 2021-03-06 15:08:51 --> Total execution time: 0.0089
INFO - 2021-03-06 17:04:26 --> Config Class Initialized
INFO - 2021-03-06 17:04:26 --> Hooks Class Initialized
DEBUG - 2021-03-06 17:04:26 --> UTF-8 Support Enabled
INFO - 2021-03-06 17:04:26 --> Utf8 Class Initialized
INFO - 2021-03-06 17:04:26 --> URI Class Initialized
DEBUG - 2021-03-06 17:04:26 --> No URI present. Default controller set.
INFO - 2021-03-06 17:04:26 --> Router Class Initialized
INFO - 2021-03-06 17:04:26 --> Output Class Initialized
INFO - 2021-03-06 17:04:26 --> Security Class Initialized
DEBUG - 2021-03-06 17:04:26 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 17:04:26 --> Input Class Initialized
INFO - 2021-03-06 17:04:26 --> Language Class Initialized
INFO - 2021-03-06 17:04:26 --> Loader Class Initialized
INFO - 2021-03-06 17:04:26 --> Helper loaded: url_helper
INFO - 2021-03-06 17:04:26 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 17:04:26 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 17:04:26 --> Database Driver Class Initialized
INFO - 2021-03-06 17:04:26 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 17:04:26 --> Controller Class Initialized
INFO - 2021-03-06 17:04:26 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 17:04:26 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 17:04:26 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 17:04:26 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 17:04:26 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 17:04:26 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 17:04:26 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 17:04:26 --> Email Class Initialized
INFO - 2021-03-06 17:04:26 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 17:04:26 --> Helper loaded: cookie_helper
INFO - 2021-03-06 17:04:26 --> Helper loaded: language_helper
DEBUG - 2021-03-06 17:04:26 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:04:26 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 17:04:26 --> Helper loaded: form_helper
INFO - 2021-03-06 17:04:26 --> Form Validation Class Initialized
INFO - 2021-03-06 17:04:26 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 17:04:26 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:04:26 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 17:04:26 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 17:04:26 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 17:04:26 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 17:04:26 --> Final output sent to browser
DEBUG - 2021-03-06 17:04:26 --> Total execution time: 0.0077
INFO - 2021-03-06 17:04:31 --> Config Class Initialized
INFO - 2021-03-06 17:04:31 --> Hooks Class Initialized
DEBUG - 2021-03-06 17:04:31 --> UTF-8 Support Enabled
INFO - 2021-03-06 17:04:31 --> Utf8 Class Initialized
INFO - 2021-03-06 17:04:31 --> URI Class Initialized
DEBUG - 2021-03-06 17:04:31 --> No URI present. Default controller set.
INFO - 2021-03-06 17:04:31 --> Router Class Initialized
INFO - 2021-03-06 17:04:31 --> Output Class Initialized
INFO - 2021-03-06 17:04:31 --> Security Class Initialized
DEBUG - 2021-03-06 17:04:31 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 17:04:31 --> Input Class Initialized
INFO - 2021-03-06 17:04:31 --> Language Class Initialized
INFO - 2021-03-06 17:04:31 --> Loader Class Initialized
INFO - 2021-03-06 17:04:31 --> Helper loaded: url_helper
INFO - 2021-03-06 17:04:31 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 17:04:31 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 17:04:31 --> Database Driver Class Initialized
INFO - 2021-03-06 17:04:31 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 17:04:31 --> Controller Class Initialized
INFO - 2021-03-06 17:04:31 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 17:04:31 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 17:04:31 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 17:04:31 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 17:04:31 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 17:04:31 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 17:04:31 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 17:04:31 --> Email Class Initialized
INFO - 2021-03-06 17:04:31 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 17:04:31 --> Helper loaded: cookie_helper
INFO - 2021-03-06 17:04:31 --> Helper loaded: language_helper
DEBUG - 2021-03-06 17:04:31 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:04:31 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 17:04:31 --> Helper loaded: form_helper
INFO - 2021-03-06 17:04:31 --> Form Validation Class Initialized
INFO - 2021-03-06 17:04:31 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 17:04:31 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:04:31 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 17:04:31 --> Helper loaded: date_helper
INFO - 2021-03-06 17:04:31 --> Config Class Initialized
INFO - 2021-03-06 17:04:31 --> Hooks Class Initialized
DEBUG - 2021-03-06 17:04:31 --> UTF-8 Support Enabled
INFO - 2021-03-06 17:04:31 --> Utf8 Class Initialized
INFO - 2021-03-06 17:04:31 --> URI Class Initialized
INFO - 2021-03-06 17:04:31 --> Router Class Initialized
INFO - 2021-03-06 17:04:31 --> Output Class Initialized
INFO - 2021-03-06 17:04:31 --> Security Class Initialized
DEBUG - 2021-03-06 17:04:31 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 17:04:31 --> Input Class Initialized
INFO - 2021-03-06 17:04:31 --> Language Class Initialized
INFO - 2021-03-06 17:04:31 --> Loader Class Initialized
INFO - 2021-03-06 17:04:31 --> Helper loaded: url_helper
INFO - 2021-03-06 17:04:31 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 17:04:31 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 17:04:31 --> Database Driver Class Initialized
INFO - 2021-03-06 17:04:31 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 17:04:31 --> Controller Class Initialized
INFO - 2021-03-06 17:04:31 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 17:04:31 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 17:04:31 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 17:04:31 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 17:04:31 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 17:04:31 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 17:04:31 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 17:04:31 --> Email Class Initialized
INFO - 2021-03-06 17:04:31 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 17:04:31 --> Helper loaded: cookie_helper
INFO - 2021-03-06 17:04:31 --> Helper loaded: language_helper
DEBUG - 2021-03-06 17:04:31 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:04:31 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 17:04:31 --> Helper loaded: form_helper
INFO - 2021-03-06 17:04:31 --> Form Validation Class Initialized
INFO - 2021-03-06 17:04:31 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 17:04:31 --> matri prov
ERROR - 2021-03-06 17:04:31 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '2148'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 17:04:31 --> usu osep
ERROR - 2021-03-06 17:04:31 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '854'
INFO - 2021-03-06 17:04:31 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 17:04:31 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 17:04:31 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 17:04:31 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 17:04:31 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 17:04:31 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 17:04:31 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 17:04:31 --> Final output sent to browser
DEBUG - 2021-03-06 17:04:31 --> Total execution time: 0.0216
INFO - 2021-03-06 17:04:45 --> Config Class Initialized
INFO - 2021-03-06 17:04:45 --> Hooks Class Initialized
DEBUG - 2021-03-06 17:04:45 --> UTF-8 Support Enabled
INFO - 2021-03-06 17:04:45 --> Utf8 Class Initialized
INFO - 2021-03-06 17:04:45 --> URI Class Initialized
INFO - 2021-03-06 17:04:45 --> Router Class Initialized
INFO - 2021-03-06 17:04:45 --> Output Class Initialized
INFO - 2021-03-06 17:04:45 --> Security Class Initialized
DEBUG - 2021-03-06 17:04:45 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 17:04:45 --> Input Class Initialized
INFO - 2021-03-06 17:04:45 --> Language Class Initialized
INFO - 2021-03-06 17:04:45 --> Loader Class Initialized
INFO - 2021-03-06 17:04:45 --> Helper loaded: url_helper
INFO - 2021-03-06 17:04:45 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 17:04:45 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 17:04:45 --> Database Driver Class Initialized
INFO - 2021-03-06 17:04:45 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 17:04:45 --> Controller Class Initialized
DEBUG - 2021-03-06 17:04:45 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 17:04:45 --> Email Class Initialized
INFO - 2021-03-06 17:04:45 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 17:04:45 --> Helper loaded: cookie_helper
INFO - 2021-03-06 17:04:45 --> Helper loaded: language_helper
DEBUG - 2021-03-06 17:04:45 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:04:45 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 17:04:45 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 17:04:45 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 17:04:45 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 17:04:45 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 17:04:45 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 17:04:45 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 17:04:45 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 17:04:45 --> Final output sent to browser
DEBUG - 2021-03-06 17:04:45 --> Total execution time: 0.0081
INFO - 2021-03-06 17:04:45 --> Config Class Initialized
INFO - 2021-03-06 17:04:45 --> Hooks Class Initialized
DEBUG - 2021-03-06 17:04:45 --> UTF-8 Support Enabled
INFO - 2021-03-06 17:04:45 --> Utf8 Class Initialized
INFO - 2021-03-06 17:04:45 --> URI Class Initialized
INFO - 2021-03-06 17:04:45 --> Router Class Initialized
INFO - 2021-03-06 17:04:45 --> Output Class Initialized
INFO - 2021-03-06 17:04:45 --> Security Class Initialized
DEBUG - 2021-03-06 17:04:45 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 17:04:45 --> Input Class Initialized
INFO - 2021-03-06 17:04:45 --> Language Class Initialized
INFO - 2021-03-06 17:04:45 --> Loader Class Initialized
INFO - 2021-03-06 17:04:45 --> Helper loaded: url_helper
INFO - 2021-03-06 17:04:45 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 17:04:45 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 17:04:45 --> Database Driver Class Initialized
INFO - 2021-03-06 17:04:45 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 17:04:45 --> Controller Class Initialized
DEBUG - 2021-03-06 17:04:45 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 17:04:45 --> Email Class Initialized
INFO - 2021-03-06 17:04:45 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 17:04:45 --> Helper loaded: cookie_helper
INFO - 2021-03-06 17:04:45 --> Helper loaded: language_helper
DEBUG - 2021-03-06 17:04:45 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:04:45 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 17:04:45 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 17:04:53 --> Config Class Initialized
INFO - 2021-03-06 17:04:53 --> Hooks Class Initialized
DEBUG - 2021-03-06 17:04:53 --> UTF-8 Support Enabled
INFO - 2021-03-06 17:04:53 --> Utf8 Class Initialized
INFO - 2021-03-06 17:04:53 --> URI Class Initialized
INFO - 2021-03-06 17:04:53 --> Router Class Initialized
INFO - 2021-03-06 17:04:53 --> Output Class Initialized
INFO - 2021-03-06 17:04:53 --> Security Class Initialized
DEBUG - 2021-03-06 17:04:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 17:04:53 --> Input Class Initialized
INFO - 2021-03-06 17:04:53 --> Language Class Initialized
INFO - 2021-03-06 17:04:53 --> Loader Class Initialized
INFO - 2021-03-06 17:04:53 --> Helper loaded: url_helper
INFO - 2021-03-06 17:04:53 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 17:04:53 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 17:04:53 --> Database Driver Class Initialized
INFO - 2021-03-06 17:04:53 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 17:04:53 --> Controller Class Initialized
DEBUG - 2021-03-06 17:04:53 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 17:04:53 --> Email Class Initialized
INFO - 2021-03-06 17:04:53 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 17:04:53 --> Helper loaded: cookie_helper
INFO - 2021-03-06 17:04:53 --> Helper loaded: language_helper
DEBUG - 2021-03-06 17:04:53 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:04:53 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 17:04:53 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 17:04:53 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 17:04:53 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 17:04:53 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 17:04:53 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 17:04:53 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 17:04:53 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 17:05:03 --> Config Class Initialized
INFO - 2021-03-06 17:05:03 --> Hooks Class Initialized
DEBUG - 2021-03-06 17:05:03 --> UTF-8 Support Enabled
INFO - 2021-03-06 17:05:03 --> Utf8 Class Initialized
INFO - 2021-03-06 17:05:03 --> URI Class Initialized
INFO - 2021-03-06 17:05:03 --> Router Class Initialized
INFO - 2021-03-06 17:05:03 --> Output Class Initialized
INFO - 2021-03-06 17:05:03 --> Security Class Initialized
DEBUG - 2021-03-06 17:05:03 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 17:05:03 --> Input Class Initialized
INFO - 2021-03-06 17:05:03 --> Language Class Initialized
INFO - 2021-03-06 17:05:03 --> Loader Class Initialized
INFO - 2021-03-06 17:05:03 --> Helper loaded: url_helper
INFO - 2021-03-06 17:05:03 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 17:05:03 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 17:05:03 --> Database Driver Class Initialized
INFO - 2021-03-06 17:05:03 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 17:05:03 --> Controller Class Initialized
DEBUG - 2021-03-06 17:05:03 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 17:05:03 --> Email Class Initialized
INFO - 2021-03-06 17:05:03 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 17:05:03 --> Helper loaded: cookie_helper
INFO - 2021-03-06 17:05:03 --> Helper loaded: language_helper
DEBUG - 2021-03-06 17:05:03 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:05:03 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 17:05:03 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 17:05:03 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 17:05:03 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 17:05:03 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 17:05:03 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 17:05:03 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 17:05:03 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 17:05:03 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_b4.php
INFO - 2021-03-06 17:05:03 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 17:05:03 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 17:05:03 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 17:05:03 --> File loaded: /home/auto/public_html/application/views/liquidaciones/unaliqui_js.php
INFO - 2021-03-06 17:05:03 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 17:05:03 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 17:05:03 --> Final output sent to browser
DEBUG - 2021-03-06 17:05:03 --> Total execution time: 0.0145
INFO - 2021-03-06 17:05:04 --> Config Class Initialized
INFO - 2021-03-06 17:05:04 --> Hooks Class Initialized
DEBUG - 2021-03-06 17:05:04 --> UTF-8 Support Enabled
INFO - 2021-03-06 17:05:04 --> Utf8 Class Initialized
INFO - 2021-03-06 17:05:04 --> URI Class Initialized
INFO - 2021-03-06 17:05:04 --> Router Class Initialized
INFO - 2021-03-06 17:05:04 --> Output Class Initialized
INFO - 2021-03-06 17:05:04 --> Security Class Initialized
DEBUG - 2021-03-06 17:05:04 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 17:05:04 --> Input Class Initialized
INFO - 2021-03-06 17:05:04 --> Language Class Initialized
INFO - 2021-03-06 17:05:04 --> Loader Class Initialized
INFO - 2021-03-06 17:05:04 --> Helper loaded: url_helper
INFO - 2021-03-06 17:05:04 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 17:05:04 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 17:05:04 --> Database Driver Class Initialized
INFO - 2021-03-06 17:05:04 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 17:05:04 --> Controller Class Initialized
DEBUG - 2021-03-06 17:05:04 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 17:05:04 --> Email Class Initialized
INFO - 2021-03-06 17:05:04 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 17:05:04 --> Helper loaded: cookie_helper
INFO - 2021-03-06 17:05:04 --> Helper loaded: language_helper
DEBUG - 2021-03-06 17:05:04 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:05:04 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 17:05:04 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 17:05:04 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 17:05:04 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 17:05:04 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 17:05:04 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 17:05:04 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 17:05:04 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 17:06:15 --> Config Class Initialized
INFO - 2021-03-06 17:06:15 --> Hooks Class Initialized
DEBUG - 2021-03-06 17:06:15 --> UTF-8 Support Enabled
INFO - 2021-03-06 17:06:15 --> Utf8 Class Initialized
INFO - 2021-03-06 17:06:15 --> URI Class Initialized
INFO - 2021-03-06 17:06:15 --> Router Class Initialized
INFO - 2021-03-06 17:06:15 --> Output Class Initialized
INFO - 2021-03-06 17:06:15 --> Security Class Initialized
DEBUG - 2021-03-06 17:06:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 17:06:15 --> Input Class Initialized
INFO - 2021-03-06 17:06:15 --> Language Class Initialized
INFO - 2021-03-06 17:06:15 --> Loader Class Initialized
INFO - 2021-03-06 17:06:15 --> Helper loaded: url_helper
INFO - 2021-03-06 17:06:15 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 17:06:15 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 17:06:15 --> Database Driver Class Initialized
INFO - 2021-03-06 17:06:15 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 17:06:15 --> Controller Class Initialized
DEBUG - 2021-03-06 17:06:15 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 17:06:15 --> Email Class Initialized
INFO - 2021-03-06 17:06:15 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 17:06:15 --> Helper loaded: cookie_helper
INFO - 2021-03-06 17:06:15 --> Helper loaded: language_helper
DEBUG - 2021-03-06 17:06:15 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:06:15 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 17:06:15 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 17:06:15 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 17:06:15 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 17:06:15 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 17:06:15 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 17:06:15 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 17:06:15 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 17:06:15 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 17:06:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 17:06:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 17:06:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 17:06:15 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 17:06:15 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 17:06:15 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 17:06:15 --> Final output sent to browser
DEBUG - 2021-03-06 17:06:15 --> Total execution time: 0.0083
INFO - 2021-03-06 17:06:16 --> Config Class Initialized
INFO - 2021-03-06 17:06:16 --> Hooks Class Initialized
DEBUG - 2021-03-06 17:06:16 --> UTF-8 Support Enabled
INFO - 2021-03-06 17:06:16 --> Utf8 Class Initialized
INFO - 2021-03-06 17:06:16 --> URI Class Initialized
INFO - 2021-03-06 17:06:16 --> Router Class Initialized
INFO - 2021-03-06 17:06:16 --> Output Class Initialized
INFO - 2021-03-06 17:06:16 --> Security Class Initialized
DEBUG - 2021-03-06 17:06:16 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 17:06:16 --> Input Class Initialized
INFO - 2021-03-06 17:06:16 --> Language Class Initialized
INFO - 2021-03-06 17:06:16 --> Loader Class Initialized
INFO - 2021-03-06 17:06:16 --> Helper loaded: url_helper
INFO - 2021-03-06 17:06:16 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 17:06:16 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 17:06:16 --> Database Driver Class Initialized
INFO - 2021-03-06 17:06:16 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 17:06:16 --> Controller Class Initialized
DEBUG - 2021-03-06 17:06:16 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 17:06:16 --> Email Class Initialized
INFO - 2021-03-06 17:06:16 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 17:06:16 --> Helper loaded: cookie_helper
INFO - 2021-03-06 17:06:16 --> Helper loaded: language_helper
DEBUG - 2021-03-06 17:06:16 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:06:16 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 17:06:16 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 17:06:16 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 17:06:16 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 17:06:16 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 17:06:16 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 17:06:16 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 17:06:16 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 17:17:04 --> Config Class Initialized
INFO - 2021-03-06 17:17:04 --> Hooks Class Initialized
DEBUG - 2021-03-06 17:17:04 --> UTF-8 Support Enabled
INFO - 2021-03-06 17:17:04 --> Utf8 Class Initialized
INFO - 2021-03-06 17:17:04 --> URI Class Initialized
INFO - 2021-03-06 17:17:04 --> Router Class Initialized
INFO - 2021-03-06 17:17:04 --> Output Class Initialized
INFO - 2021-03-06 17:17:04 --> Security Class Initialized
DEBUG - 2021-03-06 17:17:04 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 17:17:04 --> Input Class Initialized
INFO - 2021-03-06 17:17:04 --> Language Class Initialized
INFO - 2021-03-06 17:17:04 --> Loader Class Initialized
INFO - 2021-03-06 17:17:04 --> Helper loaded: url_helper
INFO - 2021-03-06 17:17:04 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 17:17:04 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 17:17:04 --> Database Driver Class Initialized
INFO - 2021-03-06 17:17:04 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 17:17:04 --> Controller Class Initialized
INFO - 2021-03-06 17:17:04 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 17:17:04 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 17:17:04 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 17:17:04 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 17:17:04 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 17:17:04 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 17:17:04 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 17:17:04 --> Email Class Initialized
INFO - 2021-03-06 17:17:04 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 17:17:04 --> Helper loaded: cookie_helper
INFO - 2021-03-06 17:17:04 --> Helper loaded: language_helper
DEBUG - 2021-03-06 17:17:04 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:17:04 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 17:17:04 --> Helper loaded: form_helper
INFO - 2021-03-06 17:17:04 --> Form Validation Class Initialized
INFO - 2021-03-06 17:17:04 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 17:17:04 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:17:04 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 17:17:04 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 17:17:04 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 17:17:04 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 17:17:04 --> Final output sent to browser
DEBUG - 2021-03-06 17:17:04 --> Total execution time: 0.0073
INFO - 2021-03-06 17:18:54 --> Config Class Initialized
INFO - 2021-03-06 17:18:54 --> Hooks Class Initialized
DEBUG - 2021-03-06 17:18:54 --> UTF-8 Support Enabled
INFO - 2021-03-06 17:18:54 --> Utf8 Class Initialized
INFO - 2021-03-06 17:18:54 --> URI Class Initialized
INFO - 2021-03-06 17:18:54 --> Router Class Initialized
INFO - 2021-03-06 17:18:54 --> Output Class Initialized
INFO - 2021-03-06 17:18:54 --> Security Class Initialized
DEBUG - 2021-03-06 17:18:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 17:18:54 --> Input Class Initialized
INFO - 2021-03-06 17:18:54 --> Language Class Initialized
INFO - 2021-03-06 17:18:54 --> Loader Class Initialized
INFO - 2021-03-06 17:18:54 --> Helper loaded: url_helper
INFO - 2021-03-06 17:18:54 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 17:18:54 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 17:18:54 --> Database Driver Class Initialized
INFO - 2021-03-06 17:18:54 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 17:18:54 --> Controller Class Initialized
INFO - 2021-03-06 17:18:54 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 17:18:54 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 17:18:54 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 17:18:54 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 17:18:54 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 17:18:54 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 17:18:54 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 17:18:54 --> Email Class Initialized
INFO - 2021-03-06 17:18:54 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 17:18:54 --> Helper loaded: cookie_helper
INFO - 2021-03-06 17:18:54 --> Helper loaded: language_helper
DEBUG - 2021-03-06 17:18:54 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:18:54 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 17:18:54 --> Helper loaded: form_helper
INFO - 2021-03-06 17:18:54 --> Form Validation Class Initialized
INFO - 2021-03-06 17:18:54 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 17:18:54 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:18:54 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 17:18:54 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 17:18:54 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 17:18:54 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 17:18:54 --> Final output sent to browser
DEBUG - 2021-03-06 17:18:54 --> Total execution time: 0.0073
INFO - 2021-03-06 17:34:49 --> Config Class Initialized
INFO - 2021-03-06 17:34:49 --> Hooks Class Initialized
DEBUG - 2021-03-06 17:34:49 --> UTF-8 Support Enabled
INFO - 2021-03-06 17:34:49 --> Utf8 Class Initialized
INFO - 2021-03-06 17:34:49 --> URI Class Initialized
INFO - 2021-03-06 17:34:49 --> Router Class Initialized
INFO - 2021-03-06 17:34:49 --> Output Class Initialized
INFO - 2021-03-06 17:34:49 --> Security Class Initialized
DEBUG - 2021-03-06 17:34:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 17:34:49 --> Input Class Initialized
INFO - 2021-03-06 17:34:49 --> Language Class Initialized
INFO - 2021-03-06 17:34:49 --> Loader Class Initialized
INFO - 2021-03-06 17:34:49 --> Helper loaded: url_helper
INFO - 2021-03-06 17:34:49 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 17:34:49 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 17:34:49 --> Database Driver Class Initialized
INFO - 2021-03-06 17:34:49 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 17:34:49 --> Controller Class Initialized
INFO - 2021-03-06 17:34:49 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 17:34:49 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 17:34:49 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 17:34:49 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 17:34:49 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 17:34:49 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 17:34:49 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 17:34:49 --> Email Class Initialized
INFO - 2021-03-06 17:34:49 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 17:34:49 --> Helper loaded: cookie_helper
INFO - 2021-03-06 17:34:49 --> Helper loaded: language_helper
DEBUG - 2021-03-06 17:34:49 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:34:49 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 17:34:49 --> Helper loaded: form_helper
INFO - 2021-03-06 17:34:49 --> Form Validation Class Initialized
INFO - 2021-03-06 17:34:49 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 17:34:49 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 17:34:49 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 17:34:49 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 17:34:49 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 17:34:49 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 17:34:49 --> Final output sent to browser
DEBUG - 2021-03-06 17:34:49 --> Total execution time: 0.0387
INFO - 2021-03-06 18:19:06 --> Config Class Initialized
INFO - 2021-03-06 18:19:06 --> Hooks Class Initialized
DEBUG - 2021-03-06 18:19:06 --> UTF-8 Support Enabled
INFO - 2021-03-06 18:19:06 --> Utf8 Class Initialized
INFO - 2021-03-06 18:19:06 --> URI Class Initialized
INFO - 2021-03-06 18:19:06 --> Router Class Initialized
INFO - 2021-03-06 18:19:06 --> Output Class Initialized
INFO - 2021-03-06 18:19:06 --> Security Class Initialized
DEBUG - 2021-03-06 18:19:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 18:19:06 --> Input Class Initialized
INFO - 2021-03-06 18:19:06 --> Language Class Initialized
INFO - 2021-03-06 18:19:06 --> Loader Class Initialized
INFO - 2021-03-06 18:19:06 --> Helper loaded: url_helper
INFO - 2021-03-06 18:19:06 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 18:19:06 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 18:19:06 --> Database Driver Class Initialized
INFO - 2021-03-06 18:19:06 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 18:19:06 --> Controller Class Initialized
INFO - 2021-03-06 18:19:06 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 18:19:06 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 18:19:06 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 18:19:06 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 18:19:06 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 18:19:06 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 18:19:06 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 18:19:06 --> Email Class Initialized
INFO - 2021-03-06 18:19:06 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 18:19:06 --> Helper loaded: cookie_helper
INFO - 2021-03-06 18:19:06 --> Helper loaded: language_helper
DEBUG - 2021-03-06 18:19:06 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 18:19:06 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 18:19:06 --> Helper loaded: form_helper
INFO - 2021-03-06 18:19:06 --> Form Validation Class Initialized
INFO - 2021-03-06 18:19:06 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 18:19:06 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 18:19:06 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 18:19:06 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 18:19:06 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 18:19:06 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 18:19:06 --> Final output sent to browser
DEBUG - 2021-03-06 18:19:06 --> Total execution time: 0.0073
INFO - 2021-03-06 18:19:06 --> Config Class Initialized
INFO - 2021-03-06 18:19:06 --> Hooks Class Initialized
DEBUG - 2021-03-06 18:19:06 --> UTF-8 Support Enabled
INFO - 2021-03-06 18:19:06 --> Utf8 Class Initialized
INFO - 2021-03-06 18:19:06 --> URI Class Initialized
INFO - 2021-03-06 18:19:06 --> Router Class Initialized
INFO - 2021-03-06 18:19:06 --> Output Class Initialized
INFO - 2021-03-06 18:19:06 --> Security Class Initialized
DEBUG - 2021-03-06 18:19:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 18:19:06 --> Input Class Initialized
INFO - 2021-03-06 18:19:06 --> Language Class Initialized
ERROR - 2021-03-06 18:19:06 --> 404 Page Not Found: Apple-touch-icon-120x120-precomposedpng/index
INFO - 2021-03-06 18:19:06 --> Config Class Initialized
INFO - 2021-03-06 18:19:06 --> Hooks Class Initialized
DEBUG - 2021-03-06 18:19:06 --> UTF-8 Support Enabled
INFO - 2021-03-06 18:19:06 --> Utf8 Class Initialized
INFO - 2021-03-06 18:19:06 --> URI Class Initialized
INFO - 2021-03-06 18:19:06 --> Router Class Initialized
INFO - 2021-03-06 18:19:06 --> Output Class Initialized
INFO - 2021-03-06 18:19:06 --> Security Class Initialized
DEBUG - 2021-03-06 18:19:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 18:19:06 --> Input Class Initialized
INFO - 2021-03-06 18:19:06 --> Language Class Initialized
ERROR - 2021-03-06 18:19:06 --> 404 Page Not Found: Apple-touch-icon-120x120png/index
INFO - 2021-03-06 18:19:06 --> Config Class Initialized
INFO - 2021-03-06 18:19:06 --> Hooks Class Initialized
DEBUG - 2021-03-06 18:19:06 --> UTF-8 Support Enabled
INFO - 2021-03-06 18:19:06 --> Utf8 Class Initialized
INFO - 2021-03-06 18:19:06 --> URI Class Initialized
INFO - 2021-03-06 18:19:06 --> Router Class Initialized
INFO - 2021-03-06 18:19:06 --> Output Class Initialized
INFO - 2021-03-06 18:19:06 --> Security Class Initialized
DEBUG - 2021-03-06 18:19:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 18:19:06 --> Input Class Initialized
INFO - 2021-03-06 18:19:06 --> Language Class Initialized
ERROR - 2021-03-06 18:19:06 --> 404 Page Not Found: Apple-touch-icon-precomposedpng/index
INFO - 2021-03-06 18:19:06 --> Config Class Initialized
INFO - 2021-03-06 18:19:06 --> Hooks Class Initialized
DEBUG - 2021-03-06 18:19:06 --> UTF-8 Support Enabled
INFO - 2021-03-06 18:19:06 --> Utf8 Class Initialized
INFO - 2021-03-06 18:19:06 --> URI Class Initialized
INFO - 2021-03-06 18:19:06 --> Router Class Initialized
INFO - 2021-03-06 18:19:06 --> Output Class Initialized
INFO - 2021-03-06 18:19:06 --> Security Class Initialized
DEBUG - 2021-03-06 18:19:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 18:19:06 --> Input Class Initialized
INFO - 2021-03-06 18:19:06 --> Language Class Initialized
ERROR - 2021-03-06 18:19:06 --> 404 Page Not Found: Apple-touch-iconpng/index
INFO - 2021-03-06 19:33:16 --> Config Class Initialized
INFO - 2021-03-06 19:33:16 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:33:16 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:33:16 --> Utf8 Class Initialized
INFO - 2021-03-06 19:33:16 --> URI Class Initialized
DEBUG - 2021-03-06 19:33:16 --> No URI present. Default controller set.
INFO - 2021-03-06 19:33:16 --> Router Class Initialized
INFO - 2021-03-06 19:33:16 --> Output Class Initialized
INFO - 2021-03-06 19:33:16 --> Security Class Initialized
DEBUG - 2021-03-06 19:33:16 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:33:16 --> Input Class Initialized
INFO - 2021-03-06 19:33:16 --> Language Class Initialized
INFO - 2021-03-06 19:33:16 --> Loader Class Initialized
INFO - 2021-03-06 19:33:16 --> Helper loaded: url_helper
INFO - 2021-03-06 19:33:16 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:33:16 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:33:16 --> Database Driver Class Initialized
INFO - 2021-03-06 19:33:16 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:33:16 --> Controller Class Initialized
INFO - 2021-03-06 19:33:16 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:33:16 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:33:16 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 19:33:16 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 19:33:16 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:33:16 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 19:33:16 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:33:16 --> Email Class Initialized
INFO - 2021-03-06 19:33:16 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:33:16 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:33:16 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:33:16 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:33:16 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:33:16 --> Helper loaded: form_helper
INFO - 2021-03-06 19:33:16 --> Form Validation Class Initialized
INFO - 2021-03-06 19:33:16 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 19:33:16 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:33:16 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 19:33:16 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 19:33:16 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 19:33:16 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 19:33:16 --> Final output sent to browser
DEBUG - 2021-03-06 19:33:16 --> Total execution time: 0.0074
INFO - 2021-03-06 19:33:35 --> Config Class Initialized
INFO - 2021-03-06 19:33:35 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:33:35 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:33:35 --> Utf8 Class Initialized
INFO - 2021-03-06 19:33:35 --> URI Class Initialized
DEBUG - 2021-03-06 19:33:35 --> No URI present. Default controller set.
INFO - 2021-03-06 19:33:35 --> Router Class Initialized
INFO - 2021-03-06 19:33:35 --> Output Class Initialized
INFO - 2021-03-06 19:33:35 --> Security Class Initialized
DEBUG - 2021-03-06 19:33:35 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:33:35 --> Input Class Initialized
INFO - 2021-03-06 19:33:35 --> Language Class Initialized
INFO - 2021-03-06 19:33:35 --> Loader Class Initialized
INFO - 2021-03-06 19:33:35 --> Helper loaded: url_helper
INFO - 2021-03-06 19:33:35 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:33:35 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:33:35 --> Database Driver Class Initialized
INFO - 2021-03-06 19:33:35 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:33:35 --> Controller Class Initialized
INFO - 2021-03-06 19:33:35 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:33:35 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:33:35 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 19:33:35 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 19:33:35 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:33:35 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 19:33:35 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:33:35 --> Email Class Initialized
INFO - 2021-03-06 19:33:35 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:33:35 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:33:35 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:33:35 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:33:35 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:33:35 --> Helper loaded: form_helper
INFO - 2021-03-06 19:33:35 --> Form Validation Class Initialized
INFO - 2021-03-06 19:33:35 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 19:33:35 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:33:35 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 19:33:35 --> Helper loaded: date_helper
INFO - 2021-03-06 19:33:35 --> Config Class Initialized
INFO - 2021-03-06 19:33:35 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:33:35 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:33:35 --> Utf8 Class Initialized
INFO - 2021-03-06 19:33:35 --> URI Class Initialized
INFO - 2021-03-06 19:33:35 --> Router Class Initialized
INFO - 2021-03-06 19:33:35 --> Output Class Initialized
INFO - 2021-03-06 19:33:35 --> Security Class Initialized
DEBUG - 2021-03-06 19:33:35 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:33:35 --> Input Class Initialized
INFO - 2021-03-06 19:33:35 --> Language Class Initialized
INFO - 2021-03-06 19:33:35 --> Loader Class Initialized
INFO - 2021-03-06 19:33:35 --> Helper loaded: url_helper
INFO - 2021-03-06 19:33:35 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:33:35 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:33:35 --> Database Driver Class Initialized
INFO - 2021-03-06 19:33:35 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:33:35 --> Controller Class Initialized
INFO - 2021-03-06 19:33:35 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:33:35 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:33:35 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 19:33:35 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 19:33:35 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:33:35 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 19:33:35 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:33:35 --> Email Class Initialized
INFO - 2021-03-06 19:33:35 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:33:35 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:33:35 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:33:35 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:33:35 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:33:35 --> Helper loaded: form_helper
INFO - 2021-03-06 19:33:35 --> Form Validation Class Initialized
INFO - 2021-03-06 19:33:35 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 19:33:35 --> matri prov
ERROR - 2021-03-06 19:33:35 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '1097'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 19:33:35 --> usu osep
ERROR - 2021-03-06 19:33:35 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '674'
INFO - 2021-03-06 19:33:35 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 19:33:35 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 19:33:35 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 19:33:35 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 19:33:35 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 19:33:35 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 19:33:35 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 19:33:35 --> Final output sent to browser
DEBUG - 2021-03-06 19:33:35 --> Total execution time: 0.0108
INFO - 2021-03-06 19:33:38 --> Config Class Initialized
INFO - 2021-03-06 19:33:38 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:33:38 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:33:38 --> Utf8 Class Initialized
INFO - 2021-03-06 19:33:38 --> URI Class Initialized
INFO - 2021-03-06 19:33:38 --> Router Class Initialized
INFO - 2021-03-06 19:33:38 --> Output Class Initialized
INFO - 2021-03-06 19:33:38 --> Security Class Initialized
DEBUG - 2021-03-06 19:33:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:33:38 --> Input Class Initialized
INFO - 2021-03-06 19:33:38 --> Language Class Initialized
INFO - 2021-03-06 19:33:38 --> Loader Class Initialized
INFO - 2021-03-06 19:33:38 --> Helper loaded: url_helper
INFO - 2021-03-06 19:33:38 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:33:38 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:33:38 --> Database Driver Class Initialized
INFO - 2021-03-06 19:33:38 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:33:38 --> Controller Class Initialized
DEBUG - 2021-03-06 19:33:38 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:33:38 --> Email Class Initialized
INFO - 2021-03-06 19:33:38 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:33:38 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:33:38 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:33:38 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:33:38 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:33:38 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:33:38 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:33:38 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 19:33:38 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 19:33:38 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:33:38 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 19:33:38 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 19:33:38 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 19:33:38 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 19:33:38 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 19:33:38 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 19:33:38 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 19:33:38 --> Final output sent to browser
DEBUG - 2021-03-06 19:33:38 --> Total execution time: 0.0138
INFO - 2021-03-06 19:33:39 --> Config Class Initialized
INFO - 2021-03-06 19:33:39 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:33:39 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:33:39 --> Utf8 Class Initialized
INFO - 2021-03-06 19:33:39 --> URI Class Initialized
INFO - 2021-03-06 19:33:39 --> Router Class Initialized
INFO - 2021-03-06 19:33:39 --> Output Class Initialized
INFO - 2021-03-06 19:33:39 --> Security Class Initialized
DEBUG - 2021-03-06 19:33:39 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:33:39 --> Input Class Initialized
INFO - 2021-03-06 19:33:39 --> Language Class Initialized
INFO - 2021-03-06 19:33:39 --> Loader Class Initialized
INFO - 2021-03-06 19:33:39 --> Helper loaded: url_helper
INFO - 2021-03-06 19:33:39 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:33:39 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:33:39 --> Database Driver Class Initialized
INFO - 2021-03-06 19:33:39 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:33:39 --> Controller Class Initialized
DEBUG - 2021-03-06 19:33:39 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:33:39 --> Email Class Initialized
INFO - 2021-03-06 19:33:39 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:33:39 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:33:39 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:33:39 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:33:39 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:33:39 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:33:39 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:33:39 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 19:33:39 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 19:33:39 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:33:50 --> Config Class Initialized
INFO - 2021-03-06 19:33:50 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:33:50 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:33:50 --> Utf8 Class Initialized
INFO - 2021-03-06 19:33:50 --> URI Class Initialized
INFO - 2021-03-06 19:33:50 --> Router Class Initialized
INFO - 2021-03-06 19:33:50 --> Output Class Initialized
INFO - 2021-03-06 19:33:50 --> Security Class Initialized
DEBUG - 2021-03-06 19:33:50 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:33:50 --> Input Class Initialized
INFO - 2021-03-06 19:33:50 --> Language Class Initialized
INFO - 2021-03-06 19:33:50 --> Loader Class Initialized
INFO - 2021-03-06 19:33:50 --> Helper loaded: url_helper
INFO - 2021-03-06 19:33:50 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:33:50 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:33:50 --> Database Driver Class Initialized
INFO - 2021-03-06 19:33:50 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:33:50 --> Controller Class Initialized
DEBUG - 2021-03-06 19:33:50 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:33:50 --> Email Class Initialized
INFO - 2021-03-06 19:33:50 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:33:50 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:33:50 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:33:50 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:33:50 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:33:50 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:33:50 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:33:50 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 19:33:50 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 19:33:50 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:34:41 --> Config Class Initialized
INFO - 2021-03-06 19:34:41 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:34:41 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:34:41 --> Utf8 Class Initialized
INFO - 2021-03-06 19:34:41 --> URI Class Initialized
INFO - 2021-03-06 19:34:41 --> Router Class Initialized
INFO - 2021-03-06 19:34:41 --> Output Class Initialized
INFO - 2021-03-06 19:34:41 --> Security Class Initialized
DEBUG - 2021-03-06 19:34:41 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:34:41 --> Input Class Initialized
INFO - 2021-03-06 19:34:41 --> Language Class Initialized
INFO - 2021-03-06 19:34:41 --> Loader Class Initialized
INFO - 2021-03-06 19:34:41 --> Helper loaded: url_helper
INFO - 2021-03-06 19:34:41 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:34:41 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:34:41 --> Database Driver Class Initialized
INFO - 2021-03-06 19:34:41 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:34:41 --> Controller Class Initialized
INFO - 2021-03-06 19:34:41 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:34:41 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:34:41 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 19:34:41 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 19:34:41 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:34:41 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 19:34:41 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:34:41 --> Email Class Initialized
INFO - 2021-03-06 19:34:41 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:34:41 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:34:41 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:34:41 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:34:41 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:34:41 --> Helper loaded: form_helper
INFO - 2021-03-06 19:34:41 --> Form Validation Class Initialized
INFO - 2021-03-06 19:34:41 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 19:34:41 --> matri prov
ERROR - 2021-03-06 19:34:41 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '1097'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 19:34:41 --> usu osep
ERROR - 2021-03-06 19:34:41 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '674'
INFO - 2021-03-06 19:34:41 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 19:34:41 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 19:34:41 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 19:34:41 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 19:34:41 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 19:34:41 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 19:34:41 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 19:34:41 --> Final output sent to browser
DEBUG - 2021-03-06 19:34:41 --> Total execution time: 0.0098
INFO - 2021-03-06 19:34:43 --> Config Class Initialized
INFO - 2021-03-06 19:34:43 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:34:43 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:34:43 --> Utf8 Class Initialized
INFO - 2021-03-06 19:34:43 --> URI Class Initialized
INFO - 2021-03-06 19:34:43 --> Router Class Initialized
INFO - 2021-03-06 19:34:43 --> Output Class Initialized
INFO - 2021-03-06 19:34:43 --> Security Class Initialized
DEBUG - 2021-03-06 19:34:43 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:34:43 --> Input Class Initialized
INFO - 2021-03-06 19:34:43 --> Language Class Initialized
INFO - 2021-03-06 19:34:43 --> Loader Class Initialized
INFO - 2021-03-06 19:34:43 --> Helper loaded: url_helper
INFO - 2021-03-06 19:34:43 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:34:43 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:34:43 --> Database Driver Class Initialized
INFO - 2021-03-06 19:34:43 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:34:43 --> Controller Class Initialized
DEBUG - 2021-03-06 19:34:43 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:34:43 --> Email Class Initialized
INFO - 2021-03-06 19:34:43 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:34:43 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:34:43 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:34:43 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:34:43 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:34:43 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:34:43 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:34:43 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 19:34:43 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 19:34:43 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:34:43 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 19:34:43 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 19:34:43 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 19:34:43 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 19:34:43 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 19:34:43 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 19:34:43 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 19:34:43 --> Final output sent to browser
DEBUG - 2021-03-06 19:34:43 --> Total execution time: 0.0079
INFO - 2021-03-06 19:34:44 --> Config Class Initialized
INFO - 2021-03-06 19:34:44 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:34:44 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:34:44 --> Utf8 Class Initialized
INFO - 2021-03-06 19:34:44 --> URI Class Initialized
INFO - 2021-03-06 19:34:44 --> Router Class Initialized
INFO - 2021-03-06 19:34:44 --> Output Class Initialized
INFO - 2021-03-06 19:34:44 --> Security Class Initialized
DEBUG - 2021-03-06 19:34:44 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:34:44 --> Input Class Initialized
INFO - 2021-03-06 19:34:44 --> Language Class Initialized
INFO - 2021-03-06 19:34:44 --> Loader Class Initialized
INFO - 2021-03-06 19:34:44 --> Helper loaded: url_helper
INFO - 2021-03-06 19:34:44 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:34:44 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:34:44 --> Database Driver Class Initialized
INFO - 2021-03-06 19:34:44 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:34:44 --> Controller Class Initialized
DEBUG - 2021-03-06 19:34:44 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:34:44 --> Email Class Initialized
INFO - 2021-03-06 19:34:44 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:34:44 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:34:44 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:34:44 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:34:44 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:34:44 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:34:44 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:34:44 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 19:34:44 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 19:34:44 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:35:15 --> Config Class Initialized
INFO - 2021-03-06 19:35:15 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:35:15 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:35:15 --> Utf8 Class Initialized
INFO - 2021-03-06 19:35:15 --> URI Class Initialized
INFO - 2021-03-06 19:35:15 --> Router Class Initialized
INFO - 2021-03-06 19:35:15 --> Output Class Initialized
INFO - 2021-03-06 19:35:15 --> Security Class Initialized
DEBUG - 2021-03-06 19:35:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:35:15 --> Input Class Initialized
INFO - 2021-03-06 19:35:15 --> Language Class Initialized
INFO - 2021-03-06 19:35:15 --> Loader Class Initialized
INFO - 2021-03-06 19:35:15 --> Helper loaded: url_helper
INFO - 2021-03-06 19:35:15 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:35:15 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:35:15 --> Database Driver Class Initialized
INFO - 2021-03-06 19:35:15 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:35:15 --> Controller Class Initialized
DEBUG - 2021-03-06 19:35:15 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:35:15 --> Email Class Initialized
INFO - 2021-03-06 19:35:15 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:35:15 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:35:15 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:35:15 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:35:15 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:35:15 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:35:15 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:35:15 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 19:35:15 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 19:35:15 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:35:51 --> Config Class Initialized
INFO - 2021-03-06 19:35:51 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:35:51 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:35:51 --> Utf8 Class Initialized
INFO - 2021-03-06 19:35:51 --> URI Class Initialized
INFO - 2021-03-06 19:35:51 --> Router Class Initialized
INFO - 2021-03-06 19:35:51 --> Output Class Initialized
INFO - 2021-03-06 19:35:51 --> Security Class Initialized
DEBUG - 2021-03-06 19:35:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:35:51 --> Input Class Initialized
INFO - 2021-03-06 19:35:51 --> Language Class Initialized
INFO - 2021-03-06 19:35:51 --> Loader Class Initialized
INFO - 2021-03-06 19:35:51 --> Helper loaded: url_helper
INFO - 2021-03-06 19:35:51 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:35:51 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:35:51 --> Database Driver Class Initialized
INFO - 2021-03-06 19:35:51 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:35:51 --> Controller Class Initialized
DEBUG - 2021-03-06 19:35:51 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:35:51 --> Email Class Initialized
INFO - 2021-03-06 19:35:51 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:35:51 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:35:51 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:35:51 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:35:51 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:35:51 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:35:51 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:35:51 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 19:35:51 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 19:35:51 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:35:54 --> Config Class Initialized
INFO - 2021-03-06 19:35:54 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:35:54 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:35:54 --> Utf8 Class Initialized
INFO - 2021-03-06 19:35:54 --> URI Class Initialized
INFO - 2021-03-06 19:35:54 --> Router Class Initialized
INFO - 2021-03-06 19:35:54 --> Output Class Initialized
INFO - 2021-03-06 19:35:54 --> Security Class Initialized
DEBUG - 2021-03-06 19:35:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:35:54 --> Input Class Initialized
INFO - 2021-03-06 19:35:54 --> Language Class Initialized
INFO - 2021-03-06 19:35:54 --> Loader Class Initialized
INFO - 2021-03-06 19:35:54 --> Helper loaded: url_helper
INFO - 2021-03-06 19:35:54 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:35:54 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:35:54 --> Database Driver Class Initialized
INFO - 2021-03-06 19:35:54 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:35:54 --> Controller Class Initialized
INFO - 2021-03-06 19:35:54 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:35:54 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:35:54 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 19:35:54 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 19:35:54 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:35:54 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 19:35:54 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:35:54 --> Email Class Initialized
INFO - 2021-03-06 19:35:54 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:35:54 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:35:54 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:35:54 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:35:54 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:35:54 --> Helper loaded: form_helper
INFO - 2021-03-06 19:35:54 --> Form Validation Class Initialized
INFO - 2021-03-06 19:35:54 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 19:35:54 --> matri prov
ERROR - 2021-03-06 19:35:54 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '1097'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 19:35:54 --> usu osep
ERROR - 2021-03-06 19:35:54 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '674'
INFO - 2021-03-06 19:35:54 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 19:35:54 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 19:35:54 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 19:35:54 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 19:35:54 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 19:35:54 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 19:35:54 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 19:35:54 --> Final output sent to browser
DEBUG - 2021-03-06 19:35:54 --> Total execution time: 0.0098
INFO - 2021-03-06 19:36:30 --> Config Class Initialized
INFO - 2021-03-06 19:36:30 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:36:30 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:36:30 --> Utf8 Class Initialized
INFO - 2021-03-06 19:36:30 --> URI Class Initialized
DEBUG - 2021-03-06 19:36:30 --> No URI present. Default controller set.
INFO - 2021-03-06 19:36:30 --> Router Class Initialized
INFO - 2021-03-06 19:36:30 --> Output Class Initialized
INFO - 2021-03-06 19:36:30 --> Security Class Initialized
DEBUG - 2021-03-06 19:36:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:36:30 --> Input Class Initialized
INFO - 2021-03-06 19:36:30 --> Language Class Initialized
INFO - 2021-03-06 19:36:30 --> Loader Class Initialized
INFO - 2021-03-06 19:36:30 --> Helper loaded: url_helper
INFO - 2021-03-06 19:36:30 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:36:30 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:36:30 --> Database Driver Class Initialized
INFO - 2021-03-06 19:36:30 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:36:30 --> Controller Class Initialized
INFO - 2021-03-06 19:36:30 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:36:30 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:36:30 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 19:36:30 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 19:36:30 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:36:30 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 19:36:30 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:36:30 --> Email Class Initialized
INFO - 2021-03-06 19:36:30 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:36:30 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:36:30 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:36:30 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:36:30 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:36:30 --> Helper loaded: form_helper
INFO - 2021-03-06 19:36:30 --> Form Validation Class Initialized
INFO - 2021-03-06 19:36:30 --> Language file loaded: language/english/auth_lang.php
INFO - 2021-03-06 19:36:30 --> Config Class Initialized
INFO - 2021-03-06 19:36:30 --> Hooks Class Initialized
DEBUG - 2021-03-06 19:36:30 --> UTF-8 Support Enabled
INFO - 2021-03-06 19:36:30 --> Utf8 Class Initialized
INFO - 2021-03-06 19:36:30 --> URI Class Initialized
INFO - 2021-03-06 19:36:30 --> Router Class Initialized
INFO - 2021-03-06 19:36:30 --> Output Class Initialized
INFO - 2021-03-06 19:36:30 --> Security Class Initialized
DEBUG - 2021-03-06 19:36:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 19:36:30 --> Input Class Initialized
INFO - 2021-03-06 19:36:30 --> Language Class Initialized
INFO - 2021-03-06 19:36:30 --> Loader Class Initialized
INFO - 2021-03-06 19:36:30 --> Helper loaded: url_helper
INFO - 2021-03-06 19:36:30 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 19:36:30 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 19:36:30 --> Database Driver Class Initialized
INFO - 2021-03-06 19:36:30 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 19:36:30 --> Controller Class Initialized
INFO - 2021-03-06 19:36:30 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 19:36:30 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 19:36:30 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 19:36:30 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 19:36:30 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 19:36:30 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 19:36:30 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 19:36:30 --> Email Class Initialized
INFO - 2021-03-06 19:36:30 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 19:36:30 --> Helper loaded: cookie_helper
INFO - 2021-03-06 19:36:30 --> Helper loaded: language_helper
DEBUG - 2021-03-06 19:36:30 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 19:36:30 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 19:36:30 --> Helper loaded: form_helper
INFO - 2021-03-06 19:36:30 --> Form Validation Class Initialized
INFO - 2021-03-06 19:36:30 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 19:36:30 --> matri prov
ERROR - 2021-03-06 19:36:30 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '1097'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 19:36:30 --> usu osep
ERROR - 2021-03-06 19:36:30 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '674'
INFO - 2021-03-06 19:36:30 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 19:36:30 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 19:36:30 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 19:36:30 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 19:36:30 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 19:36:30 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 19:36:30 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 19:36:30 --> Final output sent to browser
DEBUG - 2021-03-06 19:36:30 --> Total execution time: 0.0097
INFO - 2021-03-06 20:25:02 --> Config Class Initialized
INFO - 2021-03-06 20:25:02 --> Hooks Class Initialized
DEBUG - 2021-03-06 20:25:02 --> UTF-8 Support Enabled
INFO - 2021-03-06 20:25:02 --> Utf8 Class Initialized
INFO - 2021-03-06 20:25:02 --> URI Class Initialized
DEBUG - 2021-03-06 20:25:02 --> No URI present. Default controller set.
INFO - 2021-03-06 20:25:02 --> Router Class Initialized
INFO - 2021-03-06 20:25:02 --> Output Class Initialized
INFO - 2021-03-06 20:25:02 --> Security Class Initialized
DEBUG - 2021-03-06 20:25:02 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 20:25:02 --> Input Class Initialized
INFO - 2021-03-06 20:25:02 --> Language Class Initialized
INFO - 2021-03-06 20:25:02 --> Loader Class Initialized
INFO - 2021-03-06 20:25:02 --> Helper loaded: url_helper
INFO - 2021-03-06 20:25:02 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 20:25:02 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 20:25:02 --> Database Driver Class Initialized
INFO - 2021-03-06 20:25:02 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 20:25:02 --> Controller Class Initialized
INFO - 2021-03-06 20:25:02 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 20:25:02 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 20:25:02 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 20:25:02 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 20:25:02 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 20:25:02 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 20:25:02 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 20:25:02 --> Email Class Initialized
INFO - 2021-03-06 20:25:02 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 20:25:02 --> Helper loaded: cookie_helper
INFO - 2021-03-06 20:25:02 --> Helper loaded: language_helper
DEBUG - 2021-03-06 20:25:02 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 20:25:02 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 20:25:02 --> Helper loaded: form_helper
INFO - 2021-03-06 20:25:02 --> Form Validation Class Initialized
INFO - 2021-03-06 20:25:02 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 20:25:02 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 20:25:02 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 20:25:02 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 20:25:02 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 20:25:02 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 20:25:02 --> Final output sent to browser
DEBUG - 2021-03-06 20:25:02 --> Total execution time: 0.0085
INFO - 2021-03-06 20:40:19 --> Config Class Initialized
INFO - 2021-03-06 20:40:19 --> Hooks Class Initialized
DEBUG - 2021-03-06 20:40:19 --> UTF-8 Support Enabled
INFO - 2021-03-06 20:40:19 --> Utf8 Class Initialized
INFO - 2021-03-06 20:40:19 --> URI Class Initialized
INFO - 2021-03-06 20:40:19 --> Router Class Initialized
INFO - 2021-03-06 20:40:19 --> Output Class Initialized
INFO - 2021-03-06 20:40:19 --> Security Class Initialized
DEBUG - 2021-03-06 20:40:19 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 20:40:19 --> Input Class Initialized
INFO - 2021-03-06 20:40:19 --> Language Class Initialized
INFO - 2021-03-06 20:40:19 --> Loader Class Initialized
INFO - 2021-03-06 20:40:19 --> Helper loaded: url_helper
INFO - 2021-03-06 20:40:19 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 20:40:19 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 20:40:19 --> Database Driver Class Initialized
INFO - 2021-03-06 20:40:19 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 20:40:19 --> Controller Class Initialized
DEBUG - 2021-03-06 20:40:19 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 20:40:19 --> Email Class Initialized
INFO - 2021-03-06 20:40:19 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 20:40:19 --> Helper loaded: cookie_helper
INFO - 2021-03-06 20:40:19 --> Helper loaded: language_helper
DEBUG - 2021-03-06 20:40:19 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 20:40:19 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 20:40:19 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 20:40:19 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 20:40:19 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 20:40:19 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 20:40:19 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 20:40:19 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 20:40:19 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 20:40:19 --> Config Class Initialized
INFO - 2021-03-06 20:40:19 --> Hooks Class Initialized
DEBUG - 2021-03-06 20:40:19 --> UTF-8 Support Enabled
INFO - 2021-03-06 20:40:19 --> Utf8 Class Initialized
INFO - 2021-03-06 20:40:19 --> URI Class Initialized
INFO - 2021-03-06 20:40:19 --> Router Class Initialized
INFO - 2021-03-06 20:40:19 --> Output Class Initialized
INFO - 2021-03-06 20:40:19 --> Security Class Initialized
DEBUG - 2021-03-06 20:40:19 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 20:40:19 --> Input Class Initialized
INFO - 2021-03-06 20:40:19 --> Language Class Initialized
INFO - 2021-03-06 20:40:19 --> Loader Class Initialized
INFO - 2021-03-06 20:40:19 --> Helper loaded: url_helper
INFO - 2021-03-06 20:40:19 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 20:40:19 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 20:40:19 --> Database Driver Class Initialized
INFO - 2021-03-06 20:40:19 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 20:40:19 --> Controller Class Initialized
INFO - 2021-03-06 20:40:19 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 20:40:19 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 20:40:19 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 20:40:19 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 20:40:19 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 20:40:19 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 20:40:19 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 20:40:19 --> Email Class Initialized
INFO - 2021-03-06 20:40:19 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 20:40:19 --> Helper loaded: cookie_helper
INFO - 2021-03-06 20:40:19 --> Helper loaded: language_helper
DEBUG - 2021-03-06 20:40:19 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 20:40:19 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 20:40:19 --> Helper loaded: form_helper
INFO - 2021-03-06 20:40:19 --> Form Validation Class Initialized
INFO - 2021-03-06 20:40:19 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 20:40:19 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 20:40:19 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 20:40:19 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 20:40:19 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 20:40:19 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 20:40:19 --> Final output sent to browser
DEBUG - 2021-03-06 20:40:19 --> Total execution time: 0.0082
INFO - 2021-03-06 21:00:05 --> Config Class Initialized
INFO - 2021-03-06 21:00:05 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:00:05 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:00:05 --> Utf8 Class Initialized
INFO - 2021-03-06 21:00:05 --> URI Class Initialized
DEBUG - 2021-03-06 21:00:05 --> No URI present. Default controller set.
INFO - 2021-03-06 21:00:05 --> Router Class Initialized
INFO - 2021-03-06 21:00:05 --> Output Class Initialized
INFO - 2021-03-06 21:00:05 --> Security Class Initialized
DEBUG - 2021-03-06 21:00:05 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:00:05 --> Input Class Initialized
INFO - 2021-03-06 21:00:05 --> Language Class Initialized
INFO - 2021-03-06 21:00:05 --> Loader Class Initialized
INFO - 2021-03-06 21:00:05 --> Helper loaded: url_helper
INFO - 2021-03-06 21:00:05 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:00:05 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:00:05 --> Database Driver Class Initialized
INFO - 2021-03-06 21:00:05 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:00:05 --> Controller Class Initialized
INFO - 2021-03-06 21:00:05 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:00:05 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:00:05 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 21:00:05 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 21:00:05 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:00:05 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 21:00:05 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:00:05 --> Email Class Initialized
INFO - 2021-03-06 21:00:05 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:00:05 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:00:05 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:00:05 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:00:05 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:00:05 --> Helper loaded: form_helper
INFO - 2021-03-06 21:00:05 --> Form Validation Class Initialized
INFO - 2021-03-06 21:00:05 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 21:00:05 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:00:05 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 21:00:05 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 21:00:05 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 21:00:05 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 21:00:05 --> Final output sent to browser
DEBUG - 2021-03-06 21:00:05 --> Total execution time: 0.0072
INFO - 2021-03-06 21:00:10 --> Config Class Initialized
INFO - 2021-03-06 21:00:10 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:00:10 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:00:10 --> Utf8 Class Initialized
INFO - 2021-03-06 21:00:10 --> URI Class Initialized
DEBUG - 2021-03-06 21:00:10 --> No URI present. Default controller set.
INFO - 2021-03-06 21:00:10 --> Router Class Initialized
INFO - 2021-03-06 21:00:10 --> Output Class Initialized
INFO - 2021-03-06 21:00:10 --> Security Class Initialized
DEBUG - 2021-03-06 21:00:10 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:00:10 --> Input Class Initialized
INFO - 2021-03-06 21:00:10 --> Language Class Initialized
INFO - 2021-03-06 21:00:10 --> Loader Class Initialized
INFO - 2021-03-06 21:00:10 --> Helper loaded: url_helper
INFO - 2021-03-06 21:00:10 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:00:10 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:00:10 --> Database Driver Class Initialized
INFO - 2021-03-06 21:00:10 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:00:10 --> Controller Class Initialized
INFO - 2021-03-06 21:00:10 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:00:10 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:00:10 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 21:00:10 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 21:00:10 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:00:10 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 21:00:10 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:00:10 --> Email Class Initialized
INFO - 2021-03-06 21:00:10 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:00:10 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:00:10 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:00:10 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:00:10 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:00:10 --> Helper loaded: form_helper
INFO - 2021-03-06 21:00:10 --> Form Validation Class Initialized
INFO - 2021-03-06 21:00:10 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 21:00:10 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:00:10 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 21:00:10 --> Helper loaded: date_helper
INFO - 2021-03-06 21:00:10 --> Config Class Initialized
INFO - 2021-03-06 21:00:10 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:00:10 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:00:10 --> Utf8 Class Initialized
INFO - 2021-03-06 21:00:10 --> URI Class Initialized
INFO - 2021-03-06 21:00:10 --> Router Class Initialized
INFO - 2021-03-06 21:00:10 --> Output Class Initialized
INFO - 2021-03-06 21:00:10 --> Security Class Initialized
DEBUG - 2021-03-06 21:00:10 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:00:10 --> Input Class Initialized
INFO - 2021-03-06 21:00:10 --> Language Class Initialized
INFO - 2021-03-06 21:00:10 --> Loader Class Initialized
INFO - 2021-03-06 21:00:10 --> Helper loaded: url_helper
INFO - 2021-03-06 21:00:10 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:00:10 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:00:10 --> Database Driver Class Initialized
INFO - 2021-03-06 21:00:10 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:00:10 --> Controller Class Initialized
INFO - 2021-03-06 21:00:10 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:00:10 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:00:10 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 21:00:10 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 21:00:10 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:00:10 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 21:00:10 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:00:10 --> Email Class Initialized
INFO - 2021-03-06 21:00:10 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:00:10 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:00:10 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:00:10 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:00:10 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:00:10 --> Helper loaded: form_helper
INFO - 2021-03-06 21:00:10 --> Form Validation Class Initialized
INFO - 2021-03-06 21:00:10 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 21:00:10 --> matri prov
ERROR - 2021-03-06 21:00:10 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '2129'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 21:00:10 --> usu osep
ERROR - 2021-03-06 21:00:10 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '630'
INFO - 2021-03-06 21:00:10 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 21:00:10 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 21:00:10 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 21:00:10 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 21:00:10 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 21:00:10 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 21:00:10 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 21:00:10 --> Final output sent to browser
DEBUG - 2021-03-06 21:00:10 --> Total execution time: 0.0116
INFO - 2021-03-06 21:00:17 --> Config Class Initialized
INFO - 2021-03-06 21:00:17 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:00:17 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:00:17 --> Utf8 Class Initialized
INFO - 2021-03-06 21:00:17 --> URI Class Initialized
INFO - 2021-03-06 21:00:17 --> Router Class Initialized
INFO - 2021-03-06 21:00:17 --> Output Class Initialized
INFO - 2021-03-06 21:00:17 --> Security Class Initialized
DEBUG - 2021-03-06 21:00:17 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:00:17 --> Input Class Initialized
INFO - 2021-03-06 21:00:17 --> Language Class Initialized
INFO - 2021-03-06 21:00:17 --> Loader Class Initialized
INFO - 2021-03-06 21:00:17 --> Helper loaded: url_helper
INFO - 2021-03-06 21:00:17 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:00:17 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:00:17 --> Database Driver Class Initialized
INFO - 2021-03-06 21:00:17 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:00:17 --> Controller Class Initialized
DEBUG - 2021-03-06 21:00:17 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:00:17 --> Email Class Initialized
INFO - 2021-03-06 21:00:17 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:00:17 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:00:17 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:00:17 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:00:17 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:00:17 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:00:17 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:00:17 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 21:00:17 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 21:00:17 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:00:17 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 21:00:17 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 21:00:17 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 21:00:17 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 21:00:17 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 21:00:17 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 21:00:17 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 21:00:17 --> Final output sent to browser
DEBUG - 2021-03-06 21:00:17 --> Total execution time: 0.0079
INFO - 2021-03-06 21:00:17 --> Config Class Initialized
INFO - 2021-03-06 21:00:17 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:00:17 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:00:17 --> Utf8 Class Initialized
INFO - 2021-03-06 21:00:17 --> URI Class Initialized
INFO - 2021-03-06 21:00:17 --> Router Class Initialized
INFO - 2021-03-06 21:00:17 --> Output Class Initialized
INFO - 2021-03-06 21:00:17 --> Security Class Initialized
DEBUG - 2021-03-06 21:00:17 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:00:17 --> Input Class Initialized
INFO - 2021-03-06 21:00:17 --> Language Class Initialized
INFO - 2021-03-06 21:00:17 --> Loader Class Initialized
INFO - 2021-03-06 21:00:17 --> Helper loaded: url_helper
INFO - 2021-03-06 21:00:17 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:00:17 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:00:17 --> Database Driver Class Initialized
INFO - 2021-03-06 21:00:17 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:00:17 --> Controller Class Initialized
DEBUG - 2021-03-06 21:00:17 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:00:17 --> Email Class Initialized
INFO - 2021-03-06 21:00:17 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:00:17 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:00:17 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:00:17 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:00:17 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:00:17 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:00:17 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:00:17 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 21:00:17 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 21:00:17 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:00:53 --> Config Class Initialized
INFO - 2021-03-06 21:00:53 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:00:53 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:00:53 --> Utf8 Class Initialized
INFO - 2021-03-06 21:00:53 --> URI Class Initialized
INFO - 2021-03-06 21:00:53 --> Router Class Initialized
INFO - 2021-03-06 21:00:53 --> Output Class Initialized
INFO - 2021-03-06 21:00:53 --> Security Class Initialized
DEBUG - 2021-03-06 21:00:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:00:53 --> Input Class Initialized
INFO - 2021-03-06 21:00:53 --> Language Class Initialized
INFO - 2021-03-06 21:00:53 --> Loader Class Initialized
INFO - 2021-03-06 21:00:53 --> Helper loaded: url_helper
INFO - 2021-03-06 21:00:53 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:00:53 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:00:53 --> Database Driver Class Initialized
INFO - 2021-03-06 21:00:53 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:00:53 --> Controller Class Initialized
DEBUG - 2021-03-06 21:00:53 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:00:53 --> Email Class Initialized
INFO - 2021-03-06 21:00:53 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:00:53 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:00:53 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:00:53 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:00:53 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:00:53 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:00:53 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:00:53 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 21:00:53 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 21:00:53 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:01:06 --> Config Class Initialized
INFO - 2021-03-06 21:01:06 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:01:06 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:01:06 --> Utf8 Class Initialized
INFO - 2021-03-06 21:01:06 --> URI Class Initialized
INFO - 2021-03-06 21:01:06 --> Router Class Initialized
INFO - 2021-03-06 21:01:06 --> Output Class Initialized
INFO - 2021-03-06 21:01:06 --> Security Class Initialized
DEBUG - 2021-03-06 21:01:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:01:06 --> Input Class Initialized
INFO - 2021-03-06 21:01:06 --> Language Class Initialized
INFO - 2021-03-06 21:01:06 --> Loader Class Initialized
INFO - 2021-03-06 21:01:06 --> Helper loaded: url_helper
INFO - 2021-03-06 21:01:06 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:01:06 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:01:06 --> Database Driver Class Initialized
INFO - 2021-03-06 21:01:06 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:01:06 --> Controller Class Initialized
DEBUG - 2021-03-06 21:01:06 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:01:06 --> Email Class Initialized
INFO - 2021-03-06 21:01:06 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:01:06 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:01:06 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:01:06 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:01:06 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:01:06 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:01:06 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:01:06 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 21:01:06 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 21:01:06 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:01:06 --> Config Class Initialized
INFO - 2021-03-06 21:01:06 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:01:06 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:01:06 --> Utf8 Class Initialized
INFO - 2021-03-06 21:01:06 --> URI Class Initialized
INFO - 2021-03-06 21:01:06 --> Router Class Initialized
INFO - 2021-03-06 21:01:06 --> Output Class Initialized
INFO - 2021-03-06 21:01:06 --> Security Class Initialized
DEBUG - 2021-03-06 21:01:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:01:06 --> Input Class Initialized
INFO - 2021-03-06 21:01:06 --> Language Class Initialized
INFO - 2021-03-06 21:01:06 --> Loader Class Initialized
INFO - 2021-03-06 21:01:06 --> Helper loaded: url_helper
INFO - 2021-03-06 21:01:06 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:01:06 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:01:06 --> Database Driver Class Initialized
INFO - 2021-03-06 21:01:06 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:01:06 --> Controller Class Initialized
INFO - 2021-03-06 21:01:06 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:01:06 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:01:06 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 21:01:06 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 21:01:06 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:01:06 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 21:01:06 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:01:06 --> Email Class Initialized
INFO - 2021-03-06 21:01:06 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:01:06 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:01:06 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:01:06 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:01:06 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:01:06 --> Helper loaded: form_helper
INFO - 2021-03-06 21:01:06 --> Form Validation Class Initialized
INFO - 2021-03-06 21:01:06 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 21:01:06 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:01:06 --> Final output sent to browser
DEBUG - 2021-03-06 21:01:06 --> Total execution time: 0.0074
INFO - 2021-03-06 21:01:07 --> Config Class Initialized
INFO - 2021-03-06 21:01:07 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:01:07 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:01:07 --> Utf8 Class Initialized
INFO - 2021-03-06 21:01:07 --> URI Class Initialized
INFO - 2021-03-06 21:01:07 --> Router Class Initialized
INFO - 2021-03-06 21:01:07 --> Output Class Initialized
INFO - 2021-03-06 21:01:07 --> Security Class Initialized
DEBUG - 2021-03-06 21:01:07 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:01:07 --> Input Class Initialized
INFO - 2021-03-06 21:01:07 --> Language Class Initialized
INFO - 2021-03-06 21:01:07 --> Loader Class Initialized
INFO - 2021-03-06 21:01:07 --> Helper loaded: url_helper
INFO - 2021-03-06 21:01:07 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:01:07 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:01:07 --> Database Driver Class Initialized
INFO - 2021-03-06 21:01:07 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:01:07 --> Controller Class Initialized
INFO - 2021-03-06 21:01:07 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:01:07 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:01:07 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 21:01:07 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 21:01:07 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:01:07 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 21:01:07 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:01:07 --> Email Class Initialized
INFO - 2021-03-06 21:01:07 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:01:07 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:01:07 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:01:07 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:01:07 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:01:07 --> Helper loaded: form_helper
INFO - 2021-03-06 21:01:07 --> Form Validation Class Initialized
INFO - 2021-03-06 21:01:07 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 21:01:07 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:01:07 --> Final output sent to browser
DEBUG - 2021-03-06 21:01:07 --> Total execution time: 0.0063
INFO - 2021-03-06 21:01:22 --> Config Class Initialized
INFO - 2021-03-06 21:01:22 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:01:22 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:01:22 --> Utf8 Class Initialized
INFO - 2021-03-06 21:01:22 --> URI Class Initialized
INFO - 2021-03-06 21:01:22 --> Router Class Initialized
INFO - 2021-03-06 21:01:22 --> Output Class Initialized
INFO - 2021-03-06 21:01:22 --> Security Class Initialized
DEBUG - 2021-03-06 21:01:22 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:01:22 --> Input Class Initialized
INFO - 2021-03-06 21:01:22 --> Language Class Initialized
INFO - 2021-03-06 21:01:22 --> Loader Class Initialized
INFO - 2021-03-06 21:01:22 --> Helper loaded: url_helper
INFO - 2021-03-06 21:01:22 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:01:22 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:01:22 --> Database Driver Class Initialized
INFO - 2021-03-06 21:01:22 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:01:22 --> Controller Class Initialized
DEBUG - 2021-03-06 21:01:22 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:01:22 --> Email Class Initialized
INFO - 2021-03-06 21:01:22 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:01:22 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:01:22 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:01:22 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:01:22 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:01:22 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:01:22 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:01:22 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 21:01:22 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 21:01:22 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:01:30 --> Config Class Initialized
INFO - 2021-03-06 21:01:30 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:01:30 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:01:30 --> Utf8 Class Initialized
INFO - 2021-03-06 21:01:30 --> URI Class Initialized
INFO - 2021-03-06 21:01:30 --> Router Class Initialized
INFO - 2021-03-06 21:01:30 --> Output Class Initialized
INFO - 2021-03-06 21:01:30 --> Security Class Initialized
DEBUG - 2021-03-06 21:01:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:01:30 --> Input Class Initialized
INFO - 2021-03-06 21:01:30 --> Language Class Initialized
INFO - 2021-03-06 21:01:30 --> Loader Class Initialized
INFO - 2021-03-06 21:01:30 --> Helper loaded: url_helper
INFO - 2021-03-06 21:01:30 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:01:30 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:01:30 --> Database Driver Class Initialized
INFO - 2021-03-06 21:01:30 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:01:30 --> Controller Class Initialized
DEBUG - 2021-03-06 21:01:30 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:01:30 --> Email Class Initialized
INFO - 2021-03-06 21:01:30 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:01:30 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:01:30 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:01:30 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:01:30 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:01:30 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:01:30 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:01:30 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 21:01:30 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 21:01:30 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:02:07 --> Config Class Initialized
INFO - 2021-03-06 21:02:07 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:02:07 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:02:07 --> Utf8 Class Initialized
INFO - 2021-03-06 21:02:07 --> URI Class Initialized
DEBUG - 2021-03-06 21:02:07 --> No URI present. Default controller set.
INFO - 2021-03-06 21:02:07 --> Router Class Initialized
INFO - 2021-03-06 21:02:07 --> Output Class Initialized
INFO - 2021-03-06 21:02:07 --> Security Class Initialized
DEBUG - 2021-03-06 21:02:07 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:02:07 --> Input Class Initialized
INFO - 2021-03-06 21:02:07 --> Language Class Initialized
INFO - 2021-03-06 21:02:07 --> Loader Class Initialized
INFO - 2021-03-06 21:02:07 --> Helper loaded: url_helper
INFO - 2021-03-06 21:02:07 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:02:07 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:02:07 --> Database Driver Class Initialized
INFO - 2021-03-06 21:02:07 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:02:07 --> Controller Class Initialized
INFO - 2021-03-06 21:02:07 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:02:07 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:02:07 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 21:02:07 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 21:02:07 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:02:07 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 21:02:07 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:02:07 --> Email Class Initialized
INFO - 2021-03-06 21:02:07 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:02:07 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:02:07 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:02:07 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:02:07 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:02:07 --> Helper loaded: form_helper
INFO - 2021-03-06 21:02:07 --> Form Validation Class Initialized
INFO - 2021-03-06 21:02:07 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 21:02:07 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:02:07 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 21:02:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 21:02:07 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 21:02:07 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 21:02:07 --> Final output sent to browser
DEBUG - 2021-03-06 21:02:07 --> Total execution time: 0.0080
INFO - 2021-03-06 21:02:27 --> Config Class Initialized
INFO - 2021-03-06 21:02:27 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:02:27 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:02:27 --> Utf8 Class Initialized
INFO - 2021-03-06 21:02:27 --> URI Class Initialized
DEBUG - 2021-03-06 21:02:27 --> No URI present. Default controller set.
INFO - 2021-03-06 21:02:27 --> Router Class Initialized
INFO - 2021-03-06 21:02:27 --> Output Class Initialized
INFO - 2021-03-06 21:02:27 --> Security Class Initialized
DEBUG - 2021-03-06 21:02:27 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:02:27 --> Input Class Initialized
INFO - 2021-03-06 21:02:27 --> Language Class Initialized
INFO - 2021-03-06 21:02:27 --> Loader Class Initialized
INFO - 2021-03-06 21:02:27 --> Helper loaded: url_helper
INFO - 2021-03-06 21:02:27 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:02:27 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:02:27 --> Database Driver Class Initialized
INFO - 2021-03-06 21:02:27 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:02:27 --> Controller Class Initialized
INFO - 2021-03-06 21:02:27 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:02:27 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:02:27 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 21:02:27 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 21:02:27 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:02:27 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 21:02:27 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:02:27 --> Email Class Initialized
INFO - 2021-03-06 21:02:27 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:02:27 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:02:27 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:02:27 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:02:27 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:02:27 --> Helper loaded: form_helper
INFO - 2021-03-06 21:02:27 --> Form Validation Class Initialized
INFO - 2021-03-06 21:02:27 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 21:02:27 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:02:27 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 21:02:27 --> Helper loaded: date_helper
INFO - 2021-03-06 21:02:27 --> Config Class Initialized
INFO - 2021-03-06 21:02:27 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:02:27 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:02:27 --> Utf8 Class Initialized
INFO - 2021-03-06 21:02:27 --> URI Class Initialized
INFO - 2021-03-06 21:02:27 --> Router Class Initialized
INFO - 2021-03-06 21:02:27 --> Output Class Initialized
INFO - 2021-03-06 21:02:27 --> Security Class Initialized
DEBUG - 2021-03-06 21:02:27 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:02:27 --> Input Class Initialized
INFO - 2021-03-06 21:02:27 --> Language Class Initialized
INFO - 2021-03-06 21:02:27 --> Loader Class Initialized
INFO - 2021-03-06 21:02:27 --> Helper loaded: url_helper
INFO - 2021-03-06 21:02:27 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:02:27 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:02:27 --> Database Driver Class Initialized
INFO - 2021-03-06 21:02:27 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:02:27 --> Controller Class Initialized
INFO - 2021-03-06 21:02:27 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:02:27 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:02:27 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 21:02:27 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 21:02:27 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:02:27 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 21:02:27 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:02:27 --> Email Class Initialized
INFO - 2021-03-06 21:02:27 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:02:27 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:02:27 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:02:27 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:02:27 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:02:27 --> Helper loaded: form_helper
INFO - 2021-03-06 21:02:27 --> Form Validation Class Initialized
INFO - 2021-03-06 21:02:27 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 21:02:27 --> matri prov
ERROR - 2021-03-06 21:02:27 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '1146'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 21:02:27 --> usu osep
ERROR - 2021-03-06 21:02:27 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '1822'
INFO - 2021-03-06 21:02:27 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 21:02:27 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 21:02:27 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 21:02:27 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 21:02:27 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 21:02:27 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 21:02:27 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 21:02:27 --> Final output sent to browser
DEBUG - 2021-03-06 21:02:27 --> Total execution time: 0.0091
INFO - 2021-03-06 21:03:00 --> Config Class Initialized
INFO - 2021-03-06 21:03:00 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:03:00 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:03:00 --> Utf8 Class Initialized
INFO - 2021-03-06 21:03:00 --> URI Class Initialized
INFO - 2021-03-06 21:03:00 --> Router Class Initialized
INFO - 2021-03-06 21:03:00 --> Output Class Initialized
INFO - 2021-03-06 21:03:00 --> Security Class Initialized
DEBUG - 2021-03-06 21:03:00 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:03:00 --> Input Class Initialized
INFO - 2021-03-06 21:03:00 --> Language Class Initialized
INFO - 2021-03-06 21:03:00 --> Loader Class Initialized
INFO - 2021-03-06 21:03:00 --> Helper loaded: url_helper
INFO - 2021-03-06 21:03:00 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:03:00 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:03:00 --> Database Driver Class Initialized
INFO - 2021-03-06 21:03:00 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:03:00 --> Controller Class Initialized
DEBUG - 2021-03-06 21:03:00 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:03:00 --> Email Class Initialized
INFO - 2021-03-06 21:03:00 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:03:00 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:03:00 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:03:00 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:03:00 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:03:00 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:03:00 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:03:00 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 21:03:00 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 21:03:00 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 21:03:00 --> resu factu
ERROR - 2021-03-06 21:03:00 --> SELECT `idobrasocial`, `sigla`, `nropresentacion`, `presentacion`, `codigoanaanaefector`, `nomcodigo`, `nomdescripcion`, sum(cantidad) as Cantidades, `codigosanatorio`, `sanatorio`, sum(thonorarios) as honorarios, sum(tgastos) as gastos, sum(importecategoria) as categoria, sum(precio)  as total
FROM `Factu_deta`
WHERE `Mes_Fac` = '12'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '150'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '1935'
GROUP BY `nomcodigo`
ORDER BY `nomcodigo` ASC
INFO - 2021-03-06 21:03:00 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_b4.php
INFO - 2021-03-06 21:03:00 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 21:03:00 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 21:03:00 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 21:03:00 --> File loaded: /home/auto/public_html/application/views/facturaciones/unafactu_js.php
INFO - 2021-03-06 21:03:00 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 21:03:00 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 21:03:00 --> Final output sent to browser
DEBUG - 2021-03-06 21:03:00 --> Total execution time: 0.0129
INFO - 2021-03-06 21:03:08 --> Config Class Initialized
INFO - 2021-03-06 21:03:08 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:03:08 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:03:08 --> Utf8 Class Initialized
INFO - 2021-03-06 21:03:08 --> URI Class Initialized
INFO - 2021-03-06 21:03:08 --> Router Class Initialized
INFO - 2021-03-06 21:03:08 --> Output Class Initialized
INFO - 2021-03-06 21:03:08 --> Security Class Initialized
DEBUG - 2021-03-06 21:03:08 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:03:08 --> Input Class Initialized
INFO - 2021-03-06 21:03:08 --> Language Class Initialized
INFO - 2021-03-06 21:03:08 --> Loader Class Initialized
INFO - 2021-03-06 21:03:08 --> Helper loaded: url_helper
INFO - 2021-03-06 21:03:08 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:03:08 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:03:08 --> Database Driver Class Initialized
INFO - 2021-03-06 21:03:08 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:03:08 --> Controller Class Initialized
DEBUG - 2021-03-06 21:03:08 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:03:08 --> Email Class Initialized
INFO - 2021-03-06 21:03:08 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:03:08 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:03:08 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:03:08 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:03:08 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:03:08 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:03:08 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:03:08 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 21:03:08 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 21:03:08 --> Model "Mensajes_model" initialized
ERROR - 2021-03-06 21:03:08 --> quiero ver tengo que sumrizar porque total0 
ERROR - 2021-03-06 21:03:08 --> SELECT `nroorden`, date_format(fecharealizacion, '%d/%m/%Y') as FecRealizacion, `cgpo`, `NroAfiliado`, `cmbo`, `apno`, `NomCodigo`, `NomDescripcion`, `cantidad`, `THonorarios`, `tGastos`, `Precio` as `total`
FROM `Factu_deta`
WHERE `Mes_Fac` = '12'
AND `Anio_Fac` = '2020'
AND `IDObraSocial` = '150'
AND `NroPresentacion` = '1'
AND `CodigoSanatorio` = '0'
AND `IDNroInscripcionEfector` = '1935'
ORDER BY `FecRealizacion` ASC
 LIMIT 16
INFO - 2021-03-06 21:03:17 --> Config Class Initialized
INFO - 2021-03-06 21:03:17 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:03:17 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:03:17 --> Utf8 Class Initialized
INFO - 2021-03-06 21:03:17 --> URI Class Initialized
INFO - 2021-03-06 21:03:17 --> Router Class Initialized
INFO - 2021-03-06 21:03:17 --> Output Class Initialized
INFO - 2021-03-06 21:03:17 --> Security Class Initialized
DEBUG - 2021-03-06 21:03:17 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:03:17 --> Input Class Initialized
INFO - 2021-03-06 21:03:17 --> Language Class Initialized
INFO - 2021-03-06 21:03:17 --> Loader Class Initialized
INFO - 2021-03-06 21:03:17 --> Helper loaded: url_helper
INFO - 2021-03-06 21:03:17 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:03:17 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:03:17 --> Database Driver Class Initialized
INFO - 2021-03-06 21:03:17 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:03:17 --> Controller Class Initialized
DEBUG - 2021-03-06 21:03:17 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:03:17 --> Email Class Initialized
INFO - 2021-03-06 21:03:17 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:03:17 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:03:17 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:03:17 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:03:17 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:03:17 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:03:17 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:03:17 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 21:03:17 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 21:03:17 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 21:03:17 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_b4.php
INFO - 2021-03-06 21:03:17 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 21:03:17 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 21:03:17 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 21:03:17 --> File loaded: /home/auto/public_html/application/views/facturaciones/factu_por_pdo_js.php
INFO - 2021-03-06 21:03:17 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 21:03:17 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 21:03:17 --> Final output sent to browser
DEBUG - 2021-03-06 21:03:17 --> Total execution time: 0.0072
INFO - 2021-03-06 21:03:18 --> Config Class Initialized
INFO - 2021-03-06 21:03:18 --> Hooks Class Initialized
DEBUG - 2021-03-06 21:03:18 --> UTF-8 Support Enabled
INFO - 2021-03-06 21:03:18 --> Utf8 Class Initialized
INFO - 2021-03-06 21:03:18 --> URI Class Initialized
INFO - 2021-03-06 21:03:18 --> Router Class Initialized
INFO - 2021-03-06 21:03:18 --> Output Class Initialized
INFO - 2021-03-06 21:03:18 --> Security Class Initialized
DEBUG - 2021-03-06 21:03:18 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 21:03:18 --> Input Class Initialized
INFO - 2021-03-06 21:03:18 --> Language Class Initialized
INFO - 2021-03-06 21:03:18 --> Loader Class Initialized
INFO - 2021-03-06 21:03:18 --> Helper loaded: url_helper
INFO - 2021-03-06 21:03:18 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 21:03:18 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 21:03:18 --> Database Driver Class Initialized
INFO - 2021-03-06 21:03:18 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 21:03:18 --> Controller Class Initialized
DEBUG - 2021-03-06 21:03:18 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 21:03:18 --> Email Class Initialized
INFO - 2021-03-06 21:03:18 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 21:03:18 --> Helper loaded: cookie_helper
INFO - 2021-03-06 21:03:18 --> Helper loaded: language_helper
DEBUG - 2021-03-06 21:03:18 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 21:03:18 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 21:03:18 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 21:03:18 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 21:03:18 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 21:03:18 --> Model "Factu_deta_model" initialized
INFO - 2021-03-06 21:03:18 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 22:28:38 --> Config Class Initialized
INFO - 2021-03-06 22:28:38 --> Hooks Class Initialized
DEBUG - 2021-03-06 22:28:38 --> UTF-8 Support Enabled
INFO - 2021-03-06 22:28:38 --> Utf8 Class Initialized
INFO - 2021-03-06 22:28:38 --> URI Class Initialized
DEBUG - 2021-03-06 22:28:38 --> No URI present. Default controller set.
INFO - 2021-03-06 22:28:38 --> Router Class Initialized
INFO - 2021-03-06 22:28:38 --> Output Class Initialized
INFO - 2021-03-06 22:28:38 --> Security Class Initialized
DEBUG - 2021-03-06 22:28:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 22:28:38 --> Input Class Initialized
INFO - 2021-03-06 22:28:38 --> Language Class Initialized
INFO - 2021-03-06 22:28:38 --> Loader Class Initialized
INFO - 2021-03-06 22:28:38 --> Helper loaded: url_helper
INFO - 2021-03-06 22:28:38 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 22:28:38 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 22:28:38 --> Database Driver Class Initialized
INFO - 2021-03-06 22:28:38 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 22:28:38 --> Controller Class Initialized
INFO - 2021-03-06 22:28:38 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 22:28:38 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 22:28:38 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 22:28:38 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 22:28:38 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 22:28:38 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 22:28:38 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 22:28:38 --> Email Class Initialized
INFO - 2021-03-06 22:28:38 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 22:28:38 --> Helper loaded: cookie_helper
INFO - 2021-03-06 22:28:38 --> Helper loaded: language_helper
DEBUG - 2021-03-06 22:28:38 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 22:28:38 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 22:28:38 --> Helper loaded: form_helper
INFO - 2021-03-06 22:28:38 --> Form Validation Class Initialized
INFO - 2021-03-06 22:28:38 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 22:28:38 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 22:28:38 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 22:28:38 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 22:28:38 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 22:28:38 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 22:28:38 --> Final output sent to browser
DEBUG - 2021-03-06 22:28:38 --> Total execution time: 0.0070
INFO - 2021-03-06 22:28:49 --> Config Class Initialized
INFO - 2021-03-06 22:28:49 --> Hooks Class Initialized
DEBUG - 2021-03-06 22:28:49 --> UTF-8 Support Enabled
INFO - 2021-03-06 22:28:49 --> Utf8 Class Initialized
INFO - 2021-03-06 22:28:49 --> URI Class Initialized
DEBUG - 2021-03-06 22:28:49 --> No URI present. Default controller set.
INFO - 2021-03-06 22:28:49 --> Router Class Initialized
INFO - 2021-03-06 22:28:49 --> Output Class Initialized
INFO - 2021-03-06 22:28:49 --> Security Class Initialized
DEBUG - 2021-03-06 22:28:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 22:28:49 --> Input Class Initialized
INFO - 2021-03-06 22:28:49 --> Language Class Initialized
INFO - 2021-03-06 22:28:49 --> Loader Class Initialized
INFO - 2021-03-06 22:28:49 --> Helper loaded: url_helper
INFO - 2021-03-06 22:28:49 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 22:28:49 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 22:28:49 --> Database Driver Class Initialized
INFO - 2021-03-06 22:28:49 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 22:28:49 --> Controller Class Initialized
INFO - 2021-03-06 22:28:49 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 22:28:49 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 22:28:49 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 22:28:49 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 22:28:49 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 22:28:49 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 22:28:49 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 22:28:49 --> Email Class Initialized
INFO - 2021-03-06 22:28:49 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 22:28:49 --> Helper loaded: cookie_helper
INFO - 2021-03-06 22:28:49 --> Helper loaded: language_helper
DEBUG - 2021-03-06 22:28:49 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 22:28:49 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 22:28:49 --> Helper loaded: form_helper
INFO - 2021-03-06 22:28:49 --> Form Validation Class Initialized
INFO - 2021-03-06 22:28:49 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 22:28:49 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 22:28:49 --> Language file loaded: language/english/form_validation_lang.php
INFO - 2021-03-06 22:28:49 --> Helper loaded: date_helper
INFO - 2021-03-06 22:28:49 --> Config Class Initialized
INFO - 2021-03-06 22:28:49 --> Hooks Class Initialized
DEBUG - 2021-03-06 22:28:49 --> UTF-8 Support Enabled
INFO - 2021-03-06 22:28:49 --> Utf8 Class Initialized
INFO - 2021-03-06 22:28:49 --> URI Class Initialized
INFO - 2021-03-06 22:28:49 --> Router Class Initialized
INFO - 2021-03-06 22:28:49 --> Output Class Initialized
INFO - 2021-03-06 22:28:49 --> Security Class Initialized
DEBUG - 2021-03-06 22:28:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 22:28:49 --> Input Class Initialized
INFO - 2021-03-06 22:28:49 --> Language Class Initialized
INFO - 2021-03-06 22:28:49 --> Loader Class Initialized
INFO - 2021-03-06 22:28:49 --> Helper loaded: url_helper
INFO - 2021-03-06 22:28:49 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 22:28:49 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 22:28:49 --> Database Driver Class Initialized
INFO - 2021-03-06 22:28:49 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 22:28:49 --> Controller Class Initialized
INFO - 2021-03-06 22:28:49 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 22:28:49 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 22:28:49 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 22:28:49 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 22:28:49 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 22:28:49 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 22:28:49 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 22:28:49 --> Email Class Initialized
INFO - 2021-03-06 22:28:49 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 22:28:49 --> Helper loaded: cookie_helper
INFO - 2021-03-06 22:28:49 --> Helper loaded: language_helper
DEBUG - 2021-03-06 22:28:49 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 22:28:49 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 22:28:49 --> Helper loaded: form_helper
INFO - 2021-03-06 22:28:49 --> Form Validation Class Initialized
INFO - 2021-03-06 22:28:49 --> Language file loaded: language/english/auth_lang.php
ERROR - 2021-03-06 22:28:49 --> matri prov
ERROR - 2021-03-06 22:28:49 --> SELECT `usuarios`.*, `usuarios`.`id` as `id`, `usuarios`.`id` as `user_id`
FROM `usuarios`
WHERE `usuarios`.`id` = '1209'
ORDER BY `usuarios`.`id` DESC
 LIMIT 1
ERROR - 2021-03-06 22:28:49 --> usu osep
ERROR - 2021-03-06 22:28:49 --> SELECT `matriculaprov`, `usuario`, `clave`
FROM `usuario_osep`
WHERE `matriculaprov` = '1337'
INFO - 2021-03-06 22:28:49 --> File loaded: /home/auto/public_html/application/views/usuarios/principalb4_view.php
INFO - 2021-03-06 22:28:49 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 22:28:49 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 22:28:49 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 22:28:49 --> File loaded: /home/auto/public_html/application/views/usuarios/graficob4_js.php
INFO - 2021-03-06 22:28:49 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 22:28:49 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 22:28:49 --> Final output sent to browser
DEBUG - 2021-03-06 22:28:49 --> Total execution time: 0.0106
INFO - 2021-03-06 22:28:53 --> Config Class Initialized
INFO - 2021-03-06 22:28:53 --> Hooks Class Initialized
DEBUG - 2021-03-06 22:28:53 --> UTF-8 Support Enabled
INFO - 2021-03-06 22:28:53 --> Utf8 Class Initialized
INFO - 2021-03-06 22:28:53 --> URI Class Initialized
INFO - 2021-03-06 22:28:53 --> Router Class Initialized
INFO - 2021-03-06 22:28:53 --> Output Class Initialized
INFO - 2021-03-06 22:28:53 --> Security Class Initialized
DEBUG - 2021-03-06 22:28:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 22:28:53 --> Input Class Initialized
INFO - 2021-03-06 22:28:53 --> Language Class Initialized
INFO - 2021-03-06 22:28:53 --> Loader Class Initialized
INFO - 2021-03-06 22:28:53 --> Helper loaded: url_helper
INFO - 2021-03-06 22:28:53 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 22:28:53 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 22:28:53 --> Database Driver Class Initialized
INFO - 2021-03-06 22:28:53 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 22:28:53 --> Controller Class Initialized
DEBUG - 2021-03-06 22:28:53 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 22:28:53 --> Email Class Initialized
INFO - 2021-03-06 22:28:53 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 22:28:53 --> Helper loaded: cookie_helper
INFO - 2021-03-06 22:28:53 --> Helper loaded: language_helper
DEBUG - 2021-03-06 22:28:53 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 22:28:53 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 22:28:53 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 22:28:53 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 22:28:53 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 22:28:53 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 22:28:53 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 22:28:53 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 22:28:53 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 22:28:53 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_b4.php
INFO - 2021-03-06 22:28:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_usu_view.php
INFO - 2021-03-06 22:28:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_menu_view.php
INFO - 2021-03-06 22:28:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_encab_view.php
INFO - 2021-03-06 22:28:53 --> File loaded: /home/auto/public_html/application/views/liquidaciones/liqui_por_pdo_js.php
INFO - 2021-03-06 22:28:53 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/autob4_pie_view.php
INFO - 2021-03-06 22:28:53 --> File loaded: /home/auto/public_html/application/views/plantillas/autob4_master_view.php
INFO - 2021-03-06 22:28:53 --> Final output sent to browser
DEBUG - 2021-03-06 22:28:53 --> Total execution time: 0.0077
INFO - 2021-03-06 22:28:54 --> Config Class Initialized
INFO - 2021-03-06 22:28:54 --> Hooks Class Initialized
DEBUG - 2021-03-06 22:28:54 --> UTF-8 Support Enabled
INFO - 2021-03-06 22:28:54 --> Utf8 Class Initialized
INFO - 2021-03-06 22:28:54 --> URI Class Initialized
INFO - 2021-03-06 22:28:54 --> Router Class Initialized
INFO - 2021-03-06 22:28:54 --> Output Class Initialized
INFO - 2021-03-06 22:28:54 --> Security Class Initialized
DEBUG - 2021-03-06 22:28:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 22:28:54 --> Input Class Initialized
INFO - 2021-03-06 22:28:54 --> Language Class Initialized
INFO - 2021-03-06 22:28:54 --> Loader Class Initialized
INFO - 2021-03-06 22:28:54 --> Helper loaded: url_helper
INFO - 2021-03-06 22:28:54 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 22:28:54 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 22:28:54 --> Database Driver Class Initialized
INFO - 2021-03-06 22:28:54 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 22:28:54 --> Controller Class Initialized
DEBUG - 2021-03-06 22:28:54 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 22:28:54 --> Email Class Initialized
INFO - 2021-03-06 22:28:54 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 22:28:54 --> Helper loaded: cookie_helper
INFO - 2021-03-06 22:28:54 --> Helper loaded: language_helper
DEBUG - 2021-03-06 22:28:54 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 22:28:54 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 22:28:54 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 22:28:54 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 22:28:54 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 22:28:54 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 22:28:54 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 22:28:54 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 22:28:54 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 22:28:58 --> Config Class Initialized
INFO - 2021-03-06 22:28:58 --> Hooks Class Initialized
DEBUG - 2021-03-06 22:28:58 --> UTF-8 Support Enabled
INFO - 2021-03-06 22:28:58 --> Utf8 Class Initialized
INFO - 2021-03-06 22:28:58 --> URI Class Initialized
INFO - 2021-03-06 22:28:58 --> Router Class Initialized
INFO - 2021-03-06 22:28:58 --> Output Class Initialized
INFO - 2021-03-06 22:28:58 --> Security Class Initialized
DEBUG - 2021-03-06 22:28:58 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 22:28:58 --> Input Class Initialized
INFO - 2021-03-06 22:28:58 --> Language Class Initialized
INFO - 2021-03-06 22:28:58 --> Loader Class Initialized
INFO - 2021-03-06 22:28:58 --> Helper loaded: url_helper
INFO - 2021-03-06 22:28:58 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 22:28:58 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 22:28:58 --> Database Driver Class Initialized
INFO - 2021-03-06 22:28:58 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 22:28:58 --> Controller Class Initialized
DEBUG - 2021-03-06 22:28:58 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 22:28:58 --> Email Class Initialized
INFO - 2021-03-06 22:28:58 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 22:28:58 --> Helper loaded: cookie_helper
INFO - 2021-03-06 22:28:58 --> Helper loaded: language_helper
DEBUG - 2021-03-06 22:28:58 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 22:28:58 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 22:28:58 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 22:28:58 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 22:28:58 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 22:28:58 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 22:28:58 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 22:28:58 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 22:28:58 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 22:29:04 --> Config Class Initialized
INFO - 2021-03-06 22:29:04 --> Hooks Class Initialized
DEBUG - 2021-03-06 22:29:04 --> UTF-8 Support Enabled
INFO - 2021-03-06 22:29:04 --> Utf8 Class Initialized
INFO - 2021-03-06 22:29:04 --> URI Class Initialized
INFO - 2021-03-06 22:29:04 --> Router Class Initialized
INFO - 2021-03-06 22:29:04 --> Output Class Initialized
INFO - 2021-03-06 22:29:04 --> Security Class Initialized
DEBUG - 2021-03-06 22:29:04 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 22:29:04 --> Input Class Initialized
INFO - 2021-03-06 22:29:04 --> Language Class Initialized
INFO - 2021-03-06 22:29:04 --> Loader Class Initialized
INFO - 2021-03-06 22:29:04 --> Helper loaded: url_helper
INFO - 2021-03-06 22:29:04 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 22:29:04 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 22:29:04 --> Database Driver Class Initialized
INFO - 2021-03-06 22:29:04 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 22:29:04 --> Controller Class Initialized
DEBUG - 2021-03-06 22:29:04 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 22:29:04 --> Email Class Initialized
INFO - 2021-03-06 22:29:04 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 22:29:04 --> Helper loaded: cookie_helper
INFO - 2021-03-06 22:29:04 --> Helper loaded: language_helper
DEBUG - 2021-03-06 22:29:04 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 22:29:04 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 22:29:04 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 22:29:04 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 22:29:04 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 22:29:04 --> Model "Liquidacion_os_model" initialized
INFO - 2021-03-06 22:29:04 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 22:29:04 --> Model "Liquidacion_descuentos_model" initialized
INFO - 2021-03-06 22:29:04 --> Model "Factu_resu_model" initialized
INFO - 2021-03-06 22:29:12 --> Config Class Initialized
INFO - 2021-03-06 22:29:12 --> Hooks Class Initialized
DEBUG - 2021-03-06 22:29:12 --> UTF-8 Support Enabled
INFO - 2021-03-06 22:29:12 --> Utf8 Class Initialized
INFO - 2021-03-06 22:29:12 --> URI Class Initialized
INFO - 2021-03-06 22:29:12 --> Router Class Initialized
INFO - 2021-03-06 22:29:12 --> Output Class Initialized
INFO - 2021-03-06 22:29:12 --> Security Class Initialized
DEBUG - 2021-03-06 22:29:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 22:29:12 --> Input Class Initialized
INFO - 2021-03-06 22:29:12 --> Language Class Initialized
INFO - 2021-03-06 22:29:12 --> Loader Class Initialized
INFO - 2021-03-06 22:29:12 --> Helper loaded: url_helper
INFO - 2021-03-06 22:29:12 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 22:29:12 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 22:29:12 --> Database Driver Class Initialized
INFO - 2021-03-06 22:29:12 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 22:29:12 --> Controller Class Initialized
INFO - 2021-03-06 22:29:12 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 22:29:12 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 22:29:12 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 22:29:12 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 22:29:12 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 22:29:12 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 22:29:12 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 22:29:12 --> Email Class Initialized
INFO - 2021-03-06 22:29:12 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 22:29:12 --> Helper loaded: cookie_helper
INFO - 2021-03-06 22:29:12 --> Helper loaded: language_helper
DEBUG - 2021-03-06 22:29:12 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 22:29:12 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 22:29:12 --> Helper loaded: form_helper
INFO - 2021-03-06 22:29:12 --> Form Validation Class Initialized
INFO - 2021-03-06 22:29:12 --> Language file loaded: language/english/auth_lang.php
INFO - 2021-03-06 22:29:13 --> Config Class Initialized
INFO - 2021-03-06 22:29:13 --> Hooks Class Initialized
DEBUG - 2021-03-06 22:29:13 --> UTF-8 Support Enabled
INFO - 2021-03-06 22:29:13 --> Utf8 Class Initialized
INFO - 2021-03-06 22:29:13 --> URI Class Initialized
INFO - 2021-03-06 22:29:13 --> Router Class Initialized
INFO - 2021-03-06 22:29:13 --> Output Class Initialized
INFO - 2021-03-06 22:29:13 --> Security Class Initialized
DEBUG - 2021-03-06 22:29:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2021-03-06 22:29:13 --> Input Class Initialized
INFO - 2021-03-06 22:29:13 --> Language Class Initialized
INFO - 2021-03-06 22:29:13 --> Loader Class Initialized
INFO - 2021-03-06 22:29:13 --> Helper loaded: url_helper
INFO - 2021-03-06 22:29:13 --> Helper loaded: mod_ppal_helper
INFO - 2021-03-06 22:29:13 --> Helper loaded: mibiblio_helper
INFO - 2021-03-06 22:29:13 --> Database Driver Class Initialized
INFO - 2021-03-06 22:29:13 --> Session: Class initialized using 'database' driver.
INFO - 2021-03-06 22:29:13 --> Controller Class Initialized
INFO - 2021-03-06 22:29:13 --> Model "Certificaciones_model" initialized
INFO - 2021-03-06 22:29:13 --> Model "Usuariomasinfo_model" initialized
INFO - 2021-03-06 22:29:13 --> Model "Liqui_totalxsocio_model" initialized
INFO - 2021-03-06 22:29:13 --> Model "Estadisticas_model" initialized
INFO - 2021-03-06 22:29:13 --> Model "Mensajes_model" initialized
INFO - 2021-03-06 22:29:13 --> Model "Osepusuario_model" initialized
DEBUG - 2021-03-06 22:29:13 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
INFO - 2021-03-06 22:29:13 --> Email Class Initialized
INFO - 2021-03-06 22:29:13 --> Language file loaded: language/english/ion_auth_lang.php
INFO - 2021-03-06 22:29:13 --> Helper loaded: cookie_helper
INFO - 2021-03-06 22:29:13 --> Helper loaded: language_helper
DEBUG - 2021-03-06 22:29:13 --> Session class already loaded. Second attempt ignored.
INFO - 2021-03-06 22:29:13 --> Model "Ion_auth_model" initialized
INFO - 2021-03-06 22:29:13 --> Helper loaded: form_helper
INFO - 2021-03-06 22:29:13 --> Form Validation Class Initialized
INFO - 2021-03-06 22:29:13 --> Language file loaded: language/english/auth_lang.php
DEBUG - 2021-03-06 22:29:13 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2021-03-06 22:29:13 --> File loaded: /home/auto/public_html/application/views/usuarios/loginb4_view.php
INFO - 2021-03-06 22:29:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_enca_view.php
INFO - 2021-03-06 22:29:13 --> File loaded: /home/auto/public_html/application/views/plantillas/_parts/loginb4_pie_view.php
INFO - 2021-03-06 22:29:13 --> File loaded: /home/auto/public_html/application/views/plantillas/loginb4_master_view.php
INFO - 2021-03-06 22:29:13 --> Final output sent to browser
DEBUG - 2021-03-06 22:29:13 --> Total execution time: 0.0075
