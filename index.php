

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />

    <link rel="stylesheet" href="style.css">
    </head>

    <body>
       
        <main>

        <br/>
            <div
                class="container"n > 
                <div
                    class="row justify-content-center align-items-center g-2">
                    <div class="col">
                        <!-- Intrucciones -->
                        <h5>TEST DE ESTRÉS LABORAL</h5>
                Permite conocer en qué grado el trabajador padece los síntomas asociados
                al estré.
            <br/>
            <strong>Intrucciones:</strong>
            De los siguientes síntomas, selecciona el grado experimentado durante los
            últimos 3 meses de acuerdo al semáforo presentado.

            <span class="badge color1">1 (Nunca)</span>
            <span class="badge color1">2 (Casi nunca)</span>
            <span class="badge color3">3 (Pocas veces)</span>
            <span class="badge color4">4 (Algunas veces)</span>
            <span class="badge color5">5 (Relativamente frecuente)</span>
            <span class="badge color6">6 (Muy frecuente)</span>

   <br/> <br/>
<!-- Preguntas -->

<?php

$preguntas=[
    "Imposibilidad de Consiliar el sueno",
    "Jaquecas y dolores de cabeza. ",
    "Indigestiones o molestias gastrointestinales.",
    "Sensación de cansancio extremo o agotamiento",
    "Tendencia de comer, beber o fumar más de lo habitual",
    "Disminución del interés sexual.",
    "Respiración entrecortada o sensación de ahogo",
    "Disminución del apetito.",
    "Temblores musculares (por ejemplo tics nerviosos o
    parpadeos). ",
    "Pinchazos o sensaciones dolorosas en distintas partes
    del cuerpo ",
    "Tentaciones fuertes de no levantarse por la mañana",
    "Tendencias a sudar o palpitaciones. "

];


?>
   <div class="card">
    
    <div class="card-body">

    <?php foreach($preguntas as $index =>$pregunta){ ?>
    


       <?php echo $index;?> -. <?php echo $pregunta;?>
       <br/>
       <span class="badge color1">

        <div class="form-check form-check-inline ">
        <input
            class="form-check-input "
            type="radio"
            name="pregunta1"
           
            value="{3:option1}"
        />
        <label class="form-check-label" for="">1</label>
       </div>
       
       </span>

       <span class="badge color2">

        <div class="form-check form-check-inline ">
        <input
            class="form-check-input "
            type="radio"
            name="pregunta1"
           
            value="{3:option1}"
        />
        <label class="form-check-label" for="">2</label>
       </div>
       
       </span>

       <span class="badge color3">

        <div class="form-check form-check-inline ">
        <input
            class="form-check-input "
            type="radio"
            name="pregunta1"
           
            value="{3:option1}"
        />
        <label class="form-check-label" for="">3</label>
       </div>
       
       </span>

       <span class="badge color4">

        <div class="form-check form-check-inline ">
        <input
            class="form-check-input "
            type="radio"
            name="pregunta1"
           
            value="{3:option1}"
        />
        <label class="form-check-label" for="">4</label>
       </div>
       
       </span>

       <span class="badge color5">

        <div class="form-check form-check-inline ">
        <input
            class="form-check-input "
            type="radio"
            name="pregunta1"
           
            value="{3:option1}"
        />
        <label class="form-check-label" for="">5</label>
       </div>
       
       </span>

       <span class="badge color6">

        <div class="form-check form-check-inline ">
        <input
            class="form-check-input "
            type="radio"
            name="pregunta1"
           
            value="{3:option1}"
        />
        <label class="form-check-label" for="">6</label>
       </div>
       
       </span>

<br/>

       

    <?php } ?>

    </div>
    
       </div>
    <br/>
       
     <button type="button" class="btn btn-primary" >
        Enviar

     </button>
     
       
    
         
      
         </div>
                 <div class="col"><h5>Respuesta</h5></div>
        </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>


