<body>

   
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js" ></script>
    <button class="confetti">disparar</button>
    <br>
    <button class="fuegoArt">Fuego</button>
    <br>
    <button id="estrellas">Estrellas</button>

    <script> 
        //const jsconfetti = new JSConfetti()        
        //jsconfetti.addConfetti()

            
 
        document.getElementsByClassName("confetti")[0].addEventListener("click",()=>{
       
       
           //confetti();
           var count = 400;
           var defaults = {
                            origin: { y: 0.9 }
                           };

            function fire(particleRatio, opts) {
            confetti({
                ...defaults,
                ...opts,
                particleCount: Math.floor(count * particleRatio)
            });
            }

            fire(2, {
            spread: 160,
            startVelocity: 65,
            gravity:0.6,
            ticks: 350,
            shapes: ['star']
            });
            fire(0.2, {
            spread: 60,
            });
            fire(0.35, {
            spread: 100,
            decay: 0.91,
            scalar: 0.8
            });
            fire(0.1, {
            spread: 180,
            startVelocity: 25,
            decay: 0.92,
            scalar: 1.2
            });
            fire(0.1, {
            spread: 180,
            startVelocity: 45,
            });
   

           

        });

        document.getElementsByClassName("fuegoArt")[0].addEventListener("click",()=>{
                        var duration = 15 * 1000;
            var animationEnd = Date.now() + duration;
            var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };

            function randomInRange(min, max) {
            return Math.random() * (max - min) + min;
            }

            var interval = setInterval(function() {
            var timeLeft = animationEnd - Date.now();

            if (timeLeft <= 0) {
                return clearInterval(interval);
            }

            var particleCount = 50 * (timeLeft / duration);
            // since particles fall down, start a bit higher than random
            confetti({ ...defaults, particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } });
            confetti({ ...defaults, particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } });
            }, 250);

        });

        document.getElementById("estrellas").addEventListener("click", ()=>{
 
                            var defaults = {
                spread: 360,
                ticks: 100,
                gravity: 0,
                decay: 0.94,
                startVelocity: 30,
                                colors: ['FFE400', 'FFBD00', 'E89400', 'FFCA6C', 'FDFFB8']
                };

                confetti({
                    ...defaults,
                    particleCount: 10,
                    shapes: ['star'],
                    scalar: 0.75
                    
                });



                function shoot() {
                confetti({
                    ...defaults,
                    particleCount: 40,
                    scalar: 1.2,
                    
                });

       /*         confetti({
                    ...defaults,
                    particleCount: 10,
                    scalar: 0.75,
                    shapes: ['circle', 'star', 'square']
                });*/
                }

                //setTimeout(shoot, 0);
                //setTimeout(shoot, 100);
                //setTimeout(shoot, 200);



        })


            
    
    </script>
</body>