
        var scrollspeed=1;
        var speedjump=30;
        var startdelay= 2;
        var topspace=-10;
		var frameheight=100;
        current=scrollspeed;

        /**
         * Inicio del scroll
         * Esta función es llamada en el body de la pagina.
         * Tiene que recibir el id del scroll
         */
        function scrollStart()
        {
            dataobj = document.getElementById("scroll");
            alturaNoticias = dataobj.offsetHeight;
            dataobj.style.top = topspace + 'px';

            setTimeout("scrolling()", (startdelay * 1000));
        }

        /**
         * Funcion que realiza el movimiento
         */
        function scrolling() {
            dataobj.style.top = parseInt(dataobj.style.top) - scrollspeed + 'px';
            if (parseInt(dataobj.style.top) < alturaNoticias * (-1))
            {
                dataobj.style.top = frameheight + 'px';
                setTimeout("scrolling()", 0);
            }else{
                setTimeout("scrolling()", speedjump);
            }
        }


  