<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

DEBUG - 2019-10-17 10:38:39 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:38:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:38:39 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:38:39 --> Session class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:38:39 --> Form_validation class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:38:39 --> Total execution time: 0.0445
DEBUG - 2019-10-17 10:39:02 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:39:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:39:02 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:39:02 --> Session class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:39:02 --> Form_validation class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:39:02 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:39:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:39:02 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:39:02 --> Session class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:39:02 --> Total execution time: 0.0095
DEBUG - 2019-10-17 10:39:14 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:39:14 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:39:14 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:39:14 --> Session class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:39:14 --> Total execution time: 0.0082
DEBUG - 2019-10-17 10:39:14 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:39:14 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:39:14 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:39:14 --> Session class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:39:19 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:39:19 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:39:19 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:39:19 --> Session class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:39:19 --> Total execution time: 0.0054
DEBUG - 2019-10-17 10:39:20 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:39:20 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:39:20 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:39:20 --> Session class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:39:23 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:39:23 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:39:23 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:39:23 --> Session class already loaded. Second attempt ignored.
ERROR - 2019-10-17 10:39:23 --> en una liqui pdf
ERROR - 2019-10-17 10:39:23 --> SELECT concat(Mes_Liqui, '/', `Anio_Liqui`, '-', Nro_Liqui) as Liquidacion, `NroRecibo`, date_format(Fecha_Liquidacion, '%d/%m/%Y') as Fecha_Liquidacion, `Subtotal`, `Descuentos`, `Total`, `NroLiquiCMC`
FROM `liquidaciones_totales_por_socio`
WHERE `IDNroInscripcionEfector` = '411'
AND `Mes_Liqui` = '10'
AND `Anio_Liqui` = '2019'
AND `Nro_Liqui` = '1'
ERROR - 2019-10-17 10:39:23 --> Array
(
    [0] => Array
        (
            [0] => Array
                (
                    [0] => 10/2019-1
                    [1] => 
                    [2] => 09/10/2019
                    [3] => 73477.87
                    [4] => 66587.20
                    [5] => 6890.67
                    [6] => 306
                )

            [1] => Array
                (
                    [0] => 
                    [1] => 
                    [2] => 
                    [3] => 
                    [4] => Total
                    [5] => 6.890,67
                )

        )

)

ERROR - 2019-10-17 10:39:23 --> que passsaaaaa
ERROR - 2019-10-17 10:39:23 --> SELECT concat(Mes_Factu, '/', Anio_Factu) as Periodo, Id_OS, Sigla, Nro_Pres, Cod_Sanat, Porcentaje, Tipo, TUH, TUG, TUH+TUG as Total
FROM `liquidacion_OS`
WHERE `IDNroInscripcionEfector` = '411'
AND `Anio_liqui` = '2019'
AND `Mes_Liqui` = '10'
AND `Nro_Liqui` = '1'
ORDER BY `Id_OS`
 LIMIT 1000
DEBUG - 2019-10-17 10:39:23 --> Total execution time: 0.1176
DEBUG - 2019-10-17 10:40:04 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:40:04 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:40:04 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:40:04 --> Session class already loaded. Second attempt ignored.
ERROR - 2019-10-17 10:40:04 --> en una liqui pdf
ERROR - 2019-10-17 10:40:04 --> SELECT concat(Mes_Liqui, '/', `Anio_Liqui`, '-', Nro_Liqui) as Liquidacion, `NroRecibo`, date_format(Fecha_Liquidacion, '%d/%m/%Y') as Fecha_Liquidacion, `Subtotal`, `Descuentos`, `Total`, `NroLiquiCMC`
FROM `liquidaciones_totales_por_socio`
WHERE `IDNroInscripcionEfector` = '411'
AND `Mes_Liqui` = '10'
AND `Anio_Liqui` = '2019'
AND `Nro_Liqui` = '1'
ERROR - 2019-10-17 10:40:04 --> Array
(
    [0] => Array
        (
            [0] => Array
                (
                    [0] => 10/2019-1
                    [1] => 
                    [2] => 09/10/2019
                    [3] => 73477.87
                    [4] => 66587.20
                    [5] => 6890.67
                    [6] => 306
                )

            [1] => Array
                (
                    [0] => 
                    [1] => 
                    [2] => 
                    [3] => 
                    [4] => Total
                    [5] => 6.890,67
                )

        )

)

ERROR - 2019-10-17 10:40:04 --> que passsaaaaa
ERROR - 2019-10-17 10:40:04 --> SELECT concat(Mes_Factu, '/', Anio_Factu) as Periodo, Id_OS, Sigla, Nro_Pres, Cod_Sanat, Porcentaje, Tipo, TUH, TUG, TUH+TUG as Total
FROM `liquidacion_OS`
WHERE `IDNroInscripcionEfector` = '411'
AND `Anio_liqui` = '2019'
AND `Mes_Liqui` = '10'
AND `Nro_Liqui` = '1'
ORDER BY `Id_OS`
 LIMIT 1000
DEBUG - 2019-10-17 10:40:04 --> Total execution time: 0.0221
DEBUG - 2019-10-17 10:40:10 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:40:10 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:40:10 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:40:10 --> Session class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:40:10 --> Total execution time: 0.0136
DEBUG - 2019-10-17 10:40:10 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:40:10 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:40:10 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:40:10 --> Session class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:40:12 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:40:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:40:12 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:40:12 --> Session class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:40:20 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:40:20 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:40:20 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:40:20 --> Session class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:40:25 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:40:25 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:40:25 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:40:25 --> Session class already loaded. Second attempt ignored.
ERROR - 2019-10-17 10:40:25 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home/auto/public_html/application/models/Factu_deta_model.php:1) /home/auto/public_html/application/libraries/tcpdf/tcpdf.php 7625
DEBUG - 2019-10-17 10:40:31 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:40:31 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:40:31 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:40:31 --> Session class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:40:31 --> UTF-8 Support Enabled
DEBUG - 2019-10-17 10:40:31 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2019-10-17 10:40:31 --> Config file loaded: /home/auto/public_html/application/config/ion_auth.php
DEBUG - 2019-10-17 10:40:31 --> Session class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:40:31 --> Form_validation class already loaded. Second attempt ignored.
DEBUG - 2019-10-17 10:40:31 --> Total execution time: 0.0046
