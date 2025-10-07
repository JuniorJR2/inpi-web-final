<?php

namespace App\Http\Controllers;

use BotMan\BotMan\BotMan;
use Illuminate\Http\Request;
use BotMan\BotMan\Messages\Incoming\Answer;
use BotMan\BotMan\Messages\Outgoing\OutgoingMessage;
use BotMan\BotMan\Messages\Attachments\File;
use BotMan\BotMan\Messages\Outgoing\Actions\Button;
use BotMan\BotMan\Messages\Outgoing\Question;

class BotManController extends Controller
{
    /**
     * Place your BotMan logic here.
     */
    public function handle()
    {
        $botman = app('botman');

        $botman->fallback(function(Botman $bot) {
            $bot->typesAndWaits(1);
            $message=$bot->getMessage();
            $bot->reply('Lo siento, no entiendo: "<strong>' .$message->getText().'</strong>"'); 
        }); 
        
        $botman->hears('.*hola.*', function (Botman $bot) {
            
            $question = Question::create('Hola! ¿Como puedo ayudarte?')
            ->callbackId('seleccionar_duda')
            ->addButtons([
             Button::create('¿Qué es el INPI?')->value('inpi'),
             Button::create('¿Cómo puedo contactar con el INPI de Nacajuca?')->value('contactar'),
             Button::create('Derechos de la mujer indígena y afromexicana')->value('derechos'),
             Button::create('Fomento económico')->value('fomento'),
             Button::create('Proyectos culturales')->value('cultura'),
             Button::create('Medicina tradicional')->value('medicina'),
             Button::create('Defensoria jurídica')->value('defensoria'),
             Button::create('PAEI')->value('paei'),
             Button::create('Radiodifusora')->value('radiodifusora'),
             Button::create('Otras')->value('otras'),
             ]);

             $valorSeleccionado = null;
             $bot->ask($question, function(Answer $answer) {
                
                if ($answer->isInteractiveMessageReply()) {
                   
                    $valorSeleccionado = $answer->getValue();
                    if($valorSeleccionado=='inpi'){  
                        $link='http://127.0.0.1:8000/modulos';
                        $this->say('<p style="text-align: justify;">El Instituto Nacional de los Pueblos Indígenas (INPI) es un organismo descentralizado no sectorizado a alguna secretaría de Estado que forma parte de la Administración Pública Federal en México. Sus funciones son diseñar, ejecutar, coordinar, evaluar las políticas, programas, estrategias y proyectos para el desarrollo de los pueblos indígenas y afromexicanos del país. <br><br>Para más información ingresa al modulo <strong>Acerca de nosotros</strong>: <a href="'.$link.'" target="_blank">'.$link.'</a></p>');  
                    
                    }elseif($valorSeleccionado=='contactar'){
                        $link='http://127.0.0.1:8000/servidor/create';
                        $this->say('<p style="text-align: justify;">Puedes marcar a los numeros: <br><strong>914 337 81 63 - 914 104 03 26</strong><br>o mandar un correo electrónico a: <br><strong>jbermudez@inpi.gob.mx</strong><br><br>Para más información ingresa al modulo <strong>Contactanos</strong>: <a href="'.$link.'" target="_blank">'.$link.'</a></p>');

                    }elseif($valorSeleccionado=='derechos'){
                        
                        $questionDerechos = Question::create('Estas son algunas de las preguntas más frecuentes sobre este servicio:')
                        ->callbackId('seleccionar_duda')
                        ->addButtons([
                         Button::create('¿Principales funciones de este servicio?')->value('funciones'),
                         Button::create('¿Cuánto tiempo dura una sesión con la psicóloga')->value('tiempo'),
                         Button::create('¿Qué necesito para agendar una cita con la psicóloga?')->value('cita'),
                         Button::create('¿Cuál es el costo de una asesoria con la psicóloga?')->value('costo'),
                         Button::create('¿Qué se realiza en una asesoria con la psicóloga')->value('querealiza'),
                         Button::create('Otras')->value('otras'),
                         ]);

                        $valorSeleccionado2 = null; 
                        $this->ask($questionDerechos, function(Answer $answerDerechos){
                            if ($answerDerechos->isInteractiveMessageReply()) {
                                $valorSeleccionado2 = $answerDerechos->getValue();
                                if($valorSeleccionado2=='funciones'){
                                    $this->say('<p style="text-align: justify;"><strong>Promueve</strong> el ejercicio efectivo de los derechos de las mujeres indígenas y afromexicanas, a traves de la <strong>prevención de la violencia de género y derechos sexuales y reproductivos</strong>,además de <strong>brindar asesorías y acompañamiento</strong> a situaciones de violación de derechos de las mujeres.</p>');
                                }elseif($valorSeleccionado2=='tiempo'){
                                    $this->say('<p style="text-align: justify;"> </p>');
                                }elseif($valorSeleccionado2=='cita'){
                                    $this->say('<p style="text-align: justify;"><strong>Ingresar</strong> al apartado de citas presionando el boton de <strong>Citas</strong> para lo cual tienes que haber iniciado sesion en el sitio web, una vez allí lee atentamente "<strong>INFORMACION PARA REGISTRAR TU CITA</strong>" y rellena el formulario segun sea tu caso.</p>');
                                }elseif($valorSeleccionado2=='costo'){
                                    $this->say('<p style="text-align: justify;">Las asesorias con la psicóloga no tienen <strong>ningun costo</strong>.</p>');
                                }elseif($valorSeleccionado2=='querealiza'){
                                    $this->say('<p style="text-align: justify;">Se brinda información y ayuda en cuanto al caso de cada persona y se les dice a qué instancia debería de recurrir.</p>');
                                }elseif($valorSeleccionado2=='otras'){
                                    $link='http://127.0.0.1:8000/modulos/derechos';
                                    $this->say('<p style="text-align: justify;">Para más información ingresa al modulo <strong>Derechos de la mujer indigena y afromexicana</strong> donde encontraras la sección de preguntas frecuentes: <a href="'.$link.'" target="_blank">'.$link.'</a></p>');
                                }
                            }else{
                                $link='http://127.0.0.1:8000/servidor/create';
                                $this->say('<p style="text-align: justify;"><strong>No seleccionaste ninguna opcion</strong> si no puedes resolver tu duda contacta con nosotros para mayor información: <a href="'.$link.'" target="_blank">'.$link.'</a></p>', [
                                'parse_mode' => 'HTML'
                                ]); 
                            }
                        });
                        
                    }elseif($valorSeleccionado=='fomento'){

                        $questionDerechos = Question::create('Estas son algunas de las preguntas más frecuentes sobre este servicio:')
                        ->callbackId('seleccionar_duda')
                        ->addButtons([
                         Button::create('¿Principales funciones del servicio?')->value('valor1'),
                         Button::create('¿Cómo hago para registrar un proyecto sobre este servicio?')->value('valor2'),
                         Button::create('¿Pregunta 3?')->value('valor3'),
                         Button::create('¿Pregunta 4?')->value('valor4'),
                         Button::create('Otras')->value('otras'),
                         ]);
                        
                        $valorSeleccionado2 = null; 
                        $this->ask($questionDerechos, function(Answer $answerDerechos){
                            if ($answerDerechos->isInteractiveMessageReply()) {
                                $valorSeleccionado2 = $answerDerechos->getValue();
                                if($valorSeleccionado2=='valor1'){
                                    $this->say('<p style="text-align: justify;">Se apoya a grupos de trabajos en los proyectos que se solicitan, además de trabajos comunitarios</p>');
                                }elseif($valorSeleccionado2=='valor2'){
                                    $this->say('<p style="text-align: justify;"> </p>');
                                }elseif($valorSeleccionado2=='valor3'){
                                    $this->say('<p style="text-align: justify;"> </p>');
                                }elseif($valorSeleccionado2=='valor4'){
                                    $this->say('<p style="text-align: justify;"> </p>');
                                }elseif($valorSeleccionado2=='otras'){
                                    $link='http://127.0.0.1:8000/modulos/fomento';
                                    $this->say('<p style="text-align: justify;">Para más información ingresa al modulo <strong>Fomento economico</strong>: <a href="'.$link.'" target="_blank">'.$link.'</a></p>');
                                }
                            }else{
                                $link='http://127.0.0.1:8000/servidor/create';
                                $this->say('<p style="text-align: justify;"><strong>No seleccionaste ninguna opcion</strong> si no puedes resolver tu duda contacta con nosotros para mayor información: <a href="'.$link.'" target="_blank">'.$link.'</a></p>', [
                                'parse_mode' => 'HTML'
                                ]); 
                            }
                        });

                    }elseif($valorSeleccionado=='cultura'){

                        $questionDerechos = Question::create('Estas son algunas de las preguntas más frecuentes sobre este servicio:')
                        ->callbackId('seleccionar_duda')
                        ->addButtons([
                         Button::create('¿Principales funciones del servicio?')->value('valor1'),
                         Button::create('¿Cómo hago para registrar un proyecto sobre este servicio?')->value('valor2'),
                         Button::create('¿Cada cuánto tiempo se hacen eventos?')->value('valor3'),
                         Button::create('Otras')->value('otras'),
                         ]);
                        
                        $valorSeleccionado2 = null; 
                        $this->ask($questionDerechos, function(Answer $answerDerechos){
                            if ($answerDerechos->isInteractiveMessageReply()) {
                                $valorSeleccionado2 = $answerDerechos->getValue();
                                if($valorSeleccionado2=='valor1'){
                                    $this->say('<p style="text-align: justify;">Atender todas las solicitudes de proyectos culturales para el rescate, preservación, difusión y fortalecimiento de las expresiones del patrimonio cultural indígena y afromexicano.</p>');
                                }elseif($valorSeleccionado2=='valor2'){
                                    $this->say('<p style="text-align: justify;"> </p>');
                                }elseif($valorSeleccionado2=='valor3'){
                                    $this->say('<p style="text-align: justify;"> </p>');
                                }elseif($valorSeleccionado2=='valor4'){
                                    $this->say('<p style="text-align: justify;"> </p>');
                                }elseif($valorSeleccionado2=='otras'){
                                    $link='http://127.0.0.1:8000/ControlDivulgacion';
                                    $this->say('<p style="text-align: justify;">Para más información ingresa al modulo <strong>Proyectos culturales</strong>: <a href="'.$link.'" target="_blank">'.$link.'</a></p>');
                                }
                            }else{
                                $link='http://127.0.0.1:8000/servidor/create';
                                $this->say('<p style="text-align: justify;"><strong>No seleccionaste ninguna opcion</strong> si no puedes resolver tu duda contacta con nosotros para mayor información: <a href="'.$link.'" target="_blank">'.$link.'</a></p>', [
                                'parse_mode' => 'HTML'
                                ]); 
                            }
                        });
                    
                    }elseif($valorSeleccionado=='medicina'){

                        $questionDerechos = Question::create('Estas son algunas de las preguntas más frecuentes sobre este servicio:')
                        ->callbackId('seleccionar_duda')
                        ->addButtons([
                         Button::create('¿Principales funciones del servicio?')->value('valor1'),
                         Button::create('¿Cómo hago para registrar un proyecto sobre este servicio?')->value('valor2'),
                         Button::create('¿Quiénes son las personas que usan la medicina tradicional?')->value('valor3'),
                         Button::create('¿Pregunta 4?')->value('valor4'),
                         Button::create('Otras')->value('otras'),
                         ]);
                        
                        $valorSeleccionado2 = null; 
                        $this->ask($questionDerechos, function(Answer $answerDerechos){
                            if ($answerDerechos->isInteractiveMessageReply()) {
                                $valorSeleccionado2 = $answerDerechos->getValue();
                                if($valorSeleccionado2=='valor1'){
                                    $this->say('<p style="text-align: justify;">Promover, difundir y rescatar lo que es la medicina tradicional en la región.</p>');
                                }elseif($valorSeleccionado2=='valor2'){
                                    $this->say('<p style="text-align: justify;"> </p>');
                                }elseif($valorSeleccionado2=='valor3'){
                                    $this->say('<p style="text-align: justify;">Los parteros, curanderos, médicos tradicionales, hueseros y más.</p>');
                                }elseif($valorSeleccionado2=='valor4'){
                                    $this->say('<p style="text-align: justify;"> </p>');
                                }elseif($valorSeleccionado2=='otras'){
                                    $link='http://127.0.0.1:8000/modulos/medicina';
                                    $this->say('<p style="text-align: justify;">Para más información ingresa al modulo <strong>Medicina tradicional</strong>: <a href="'.$link.'" target="_blank">'.$link.'</a></p>');
                                }
                            }else{
                                $link='http://127.0.0.1:8000/servidor/create';
                                $this->say('<p style="text-align: justify;"><strong>No seleccionaste ninguna opcion</strong> si no puedes resolver tu duda contacta con nosotros para mayor información: <a href="'.$link.'" target="_blank">'.$link.'</a></p>', [
                                'parse_mode' => 'HTML'
                                ]); 
                            }
                        });

                    }elseif($valorSeleccionado=='defensoria'){

                        $questionDerechos = Question::create('Estas son algunas de las preguntas más frecuentes sobre este servicio:')
                        ->callbackId('seleccionar_duda')
                        ->addButtons([
                         Button::create('¿Principales funciones del servicio?')->value('valor1'),
                         Button::create('¿Cuál es el costo de una sesión en este servicio?')->value('valor2'),
                         Button::create('¿Qué necesito para agendar una cita en este servicio?')->value('valor3'),
                         Button::create('¿Cuál es el tiempo promedio de asesoría de un caso?')->value('valor4'),
                         Button::create('¿En qué lenguajes se hacen las asesorías?')->value('valor5'),
                         Button::create('¿De qué municipios pueden ser los casos que traen las personas?')->value('valor6'),
                         Button::create('Otras')->value('otras'),
                         ]);
                        
                        $valorSeleccionado2 = null; 
                        $this->ask($questionDerechos, function(Answer $answerDerechos){
                            if ($answerDerechos->isInteractiveMessageReply()) {
                                $valorSeleccionado2 = $answerDerechos->getValue();
                                if($valorSeleccionado2=='valor1'){
                                    $this->say('<p style="text-align: justify;">Dar asesoría a las personas que acuden y si es necesario se les brinda un acompañamiento de su caso.</p>');
                                }elseif($valorSeleccionado2=='valor2'){
                                    $this->say('<p style="text-align: justify;"> </p>');
                                }elseif($valorSeleccionado2=='valor3'){
                                    $this->say('<p style="text-align: justify;"> </p>');
                                }elseif($valorSeleccionado2=='valor4'){
                                    $this->say('<p style="text-align: justify;">Según la complejidad del caso que se este llevando, puede tardar meses o incluso años.</p>');
                                }elseif($valorSeleccionado2=='valor5'){
                                    $this->say('<p style="text-align: justify;">Español y Yokot’an (Chontal de Tabasco).</p>');
                                }elseif($valorSeleccionado2=='valor6'){
                                    $this->say('<p style="text-align: justify;">De Jalpa, Nacajuca, Comalcalco, Cárdenas y Cunduacán.</p>');
                                }elseif($valorSeleccionado2=='otras'){
                                    $link='http://127.0.0.1:8000/routes_div_ext';
                                    $this->say('<p style="text-align: justify;">Para más información ingresa al modulo <strong>Defensoria jurídica</strong>: <a href="'.$link.'" target="_blank">'.$link.'</a></p>');
                                }
                            }else{
                                $link='http://127.0.0.1:8000/servidor/create';
                                $this->say('<p style="text-align: justify;"><strong>No seleccionaste ninguna opcion</strong> si no puedes resolver tu duda contacta con nosotros para mayor información: <a href="'.$link.'" target="_blank">'.$link.'</a></p>', [
                                'parse_mode' => 'HTML'
                                ]); 
                            }
                        });

                    }elseif($valorSeleccionado=='paei'){

                        $questionDerechos = Question::create('Estas son algunas de las preguntas más frecuentes sobre este servicio:')
                        ->callbackId('seleccionar_duda')
                        ->addButtons([
                         Button::create('¿Principales funciones del servicio?')->value('valor1'),
                         Button::create('¿Cuáles son sus áreas de influencia?')->value('valor2'),
                         Button::create('¿Objetivos del servicio?')->value('valor3'),
                         Button::create('¿Cuál es la población que puede participar en el programa?')->value('valor4'),
                         Button::create('¿Cuál son las modalidades de apoyo?')->value('valor5'),
                         Button::create('Otras')->value('otras'),
                         ]);
                        
                        $valorSeleccionado2 = null; 
                        $this->ask($questionDerechos, function(Answer $answerDerechos){
                            if ($answerDerechos->isInteractiveMessageReply()) {
                                $valorSeleccionado2 = $answerDerechos->getValue();
                                if($valorSeleccionado2=='valor1'){
                                    $this->say('<p style="text-align: justify;">Atención a los jóvenes estudiantes pertenecientes a los pueblos y comunidades indígenas y afromexicanas de 6 a 29 años de edad que no tienen acceso a la educación, por medio de servicios de alimentación, hospedaje, apoyos y actividades complementarias, priorizando aquellos que no tienen opciones educativas en su comunidad, con la finalidad de disminuir la deserción y el rezago educativo, garantizando el ejercicio efectivo de su derecho a la educación.</p>');
                                }elseif($valorSeleccionado2=='valor2'){
                                    $this->say('<p style="text-align: justify;">Nacajuca, Centro y Centla</p>');
                                }elseif($valorSeleccionado2=='valor3'){
                                    $this->say('<p style="text-align: justify;">•	Proporcionar los servicios de hospedaje y alimentación saludable a través de las Casas de la Niñez Indígena.<br>•	Apoyar a las Casas y Comedores Comunitarios del Estudiante Indígena con insumos para la preparación de alimentos, que cumplan con las características de saludable y culturalmente adecuados, así como de artículos de higiene personal.<br>•	Proporcionar servicio de alimentación que cumpla con las características de saludable y culturalmente adecuada, artículos de higiene personal, así como hospedaje a estudiantes de nivel superior, a través de las Casas y Comedores Universitarios Indígenas.<br>•	Otorgar apoyos complementarios a estudiantes indígenas y afromexicanos de nivel superior y maestría, que permitan la continuidad, conclusión y titulación, de sus estudios.<br>•	Apoyar actividades complementarias en los ámbitos cultural, lingüístico y social en todas las modalidades de atención, que permita fortalecer la formación integral en el contexto comunitario de la población atendida.</p>');
                                }elseif($valorSeleccionado2=='valor4'){
                                    $this->say('<p style="text-align: justify;">Niñas, niños, adolescentes y jóvenes estudiantes, de 5 a 29 años, pertenecientes a los pueblos y comunidades indígenas y afromexicanas, inscritos en escuelas públicas hasta nivel de maestría.</p>');
                                }elseif($valorSeleccionado2=='valor5'){
                                    $this->say('<p style="text-align: justify;">•	<strong>Casa de la Niñez Indígena:</strong> Brinda alimentación, hospedaje y actividades complementarias a la población beneficiaria, atendiendo preferentemente a aquella que proviene de comunidades y localidades que no cuentan con opciones educativas en dicho lugar. Estas Casas son administradas y operadas por el INPI.<br>•	<strong>Comedor de la Niñez Indígena:</strong> Brinda alimentación y actividades complementarias a la población beneficiaria que vive en la comunidad y localidad donde se ubica el centro educativo al que asiste. Estos Comedores son administrados y operados por el INPI.<br>•	<strong>Casa Comunitaria del Estudiante Indígena:</strong> En estas Casas se brinda hospedaje, alimentación y actividades complementarias a los estudiantes indígenas. El hospedaje es proporcionado y garantizado por la instancia que administra la Casa. El INPI aporta los insumos para la preparación de alimentos, artículos de higiene personal y actividades complementarias para los beneficiarios. Estos espacios son administrados y operados por instancias comunitarias y, en algunos casos debidamente justificados, instancias municipales y estatales.<br>•	<strong>Comedor Comunitario del Estudiante Indígena:</strong> En estos Comedores se brinda alimentación y actividades complementarias para los estudiantes indígenas. Para tal efecto el INPI aporta los insumos para la preparación de alimentos, artículos de higiene personal y actividades complementarias para los beneficiarios. Estos Comedores son administrados y operados por instancias comunitarias y, en algunos casos debidamente justificados, instancias municipales y estatales.<br>•	<strong>Casa Universitaria Indígena:</strong> En estos espacios se brinda alimentación, hospedaje y actividades complementarias a estudiantes de nivel superior y maestría, atendiendo preferentemente a aquellos que provienen de comunidades y localidades que no cuentan con opciones educativas en estos niveles. Estos espacios son administrados y operados por el INPI.<br>•	<strong>Comedor Universitario Indígena:</strong> En estos espacios se brinda alimentación y actividades complementarias a estudiantes de nivel superior y maestría, atendiendo preferentemente aquellos que provienen de comunidades y localidades que no cuentan con opciones educativas en estos niveles. Estos espacios son administrados y operados por el INPI.<br>•	<strong>Apoyos Complementarios para la Educación Superior</strong> (Licenciatura o equivalente y Maestría) y Titulación para estudiantes indígenas y afromexicanos de estos niveles, a fin de favorecer la continuidad, conclusión y titulación de sus estudios respectivos.</p>');
                                }elseif($valorSeleccionado2=='otras'){
                                    $link='http://127.0.0.1:8000/modulos/probipi';
                                    $this->say('<p style="text-align: justify;">Para más información ingresa al modulo <strong>PAEI</strong>: <a href="'.$link.'" target="_blank">'.$link.'</a></p>');
                                }
                            }else{
                                $link='http://127.0.0.1:8000/servidor/create';
                                $this->say('<p style="text-align: justify;"><strong>No seleccionaste ninguna opcion</strong> si no puedes resolver tu duda contacta con nosotros para mayor información: <a href="'.$link.'" target="_blank">'.$link.'</a></p>', [
                                'parse_mode' => 'HTML'
                                ]); 
                            }
                        });

                    }elseif($valorSeleccionado=='radiodifusora'){
                        $questionDerechos = Question::create('Estas son algunas de las preguntas más frecuentes sobre la radiodifusora:')
                        ->callbackId('seleccionar_duda')
                        ->addButtons([
                         Button::create('¿Principales funciones del servicio?')->value('valor1'),
                         Button::create('¿Cuál es la frecuencia en la que se transmite la radio?')->value('valor2'),
                         Button::create('¿Cuál es la cobertura de la radiodifusora?')->value('valor3'),
                         Button::create('¿En qué idiomas esta la programación que se presenta?')->value('valor4'),
                         Button::create('¿Cuánto tiempo dura la programación?')->value('valor5'),
                         Button::create('¿Se permite la colaboración con alguna marca para mostrar comerciales?')->value('valor6'),
                         Button::create('¿Qué tipo de programación tiene la radiodifusora?')->value('valor7'),
                         Button::create('Otras')->value('otras'),
                         ]);
                        
                        $valorSeleccionado2 = null; 
                        $this->ask($questionDerechos, function(Answer $answerDerechos){
                            if ($answerDerechos->isInteractiveMessageReply()) {
                                $valorSeleccionado2 = $answerDerechos->getValue();
                                if($valorSeleccionado2=='valor1'){
                                    $this->say('<p style="text-align: justify;">Ser un medio de información y comunicación  para el Pueblo chontal de Tabasco, además de  fortalecer la lengua Yokot´an  a través de nuestros diferentes espacios de locución.</p>');
                                }elseif($valorSeleccionado2=='valor2'){
                                    $this->say('98.7 FM.');
                                }elseif($valorSeleccionado2=='valor3'){
                                    $this->say('<p style="text-align: justify;">7 municipios: Centro, Centla, Cunducan, Nacajuca, Jalpa de Méndez, Comalcalco y Macuspana.</p>');
                                }elseif($valorSeleccionado2=='valor4'){
                                    $this->say('<p style="text-align: justify;">La radiodifusora es bilingüe, los idiomas que se usan son el español y el Yokot’an (Chontal de Tabasco).</p>');
                                }elseif($valorSeleccionado2=='valor5'){
                                    $this->say('24 horas.');
                                }elseif($valorSeleccionado2=='valor6'){
                                    $this->say('<p style="text-align: justify;">No, la radiodifusora es cien porciento cultural, por lo que no se permite ningún comercial de ninguna empresa o institución.</p>');
                                }elseif($valorSeleccionado2=='valor7'){
                                    $this->say('<p style="text-align: justify;">Noticias nacionales y estatales, música variada, programas con locución en vivo, además de programas educativos para fomentar la cultura y programas para saludos y avisos.</p>');
                                }elseif($valorSeleccionado2=='otras'){
                                    $link='http://127.0.0.1:8000/modulos/radio';
                                    $this->say('<p style="text-align: justify;">Para más información ingresa al modulo <strong>Radiodifusora</strong>: <a href="'.$link.'" target="_blank">'.$link.'</a></p>');
                                }
                            }else{
                                $link='http://127.0.0.1:8000/servidor/create';
                                $this->say('<p style="text-align: justify;"><strong>No seleccionaste ninguna opcion</strong> si no puedes resolver tu duda contacta con nosotros para mayor información: <a href="'.$link.'" target="_blank">'.$link.'</a></p>', [
                                'parse_mode' => 'HTML'
                                ]); 
                            }
                        });
                        
                    }elseif($valorSeleccionado=='otras'){
                        $this->say('¿Qué otra duda tienes?');

                    }else{
                        $this->say('No seleccionaste ninguna opcion'); 
                    }
                 }else{
                    $link='http://127.0.0.1:8000/servidor/create';
                    $this->say('<p style="text-align: justify;"><strong>No seleccionaste ninguna opcion</strong> si no puedes resolver tu duda contacta con nosotros para mayor información: <a href="'.$link.'" target="_blank">'.$link.'</a></p>', [
                    'parse_mode' => 'HTML'
                    ]); 
                 }
             });   
        });
        
        /*********************************** Preguntas abiertas ************************************/
        $botman->hears('.*cada cuanto|cada cuánto|cuanto tiempo|cuánto tiempo|cuantos.* .*proyecto|proyectos.*', function (Botman $bot) {
            $bot->typesAndWaits(1);
            $bot->reply('<p style="text-align: justify;">Cada que sale la oportunidad, cuando la gente esta interesada en realizar un proyecto nuevo y que se vea factible</p>'); 
        });

        $botman->hears('.*cada cuanto|cada cuánto|cuanto tiempo|cuánto tiempo|cuantos.* .*evento|eventos.*', function (Botman $bot) {
            $bot->typesAndWaits(1);
            $bot->reply('<p style="text-align: justify;">Depende de la epoca del año y de que tan interesada este la gente en realizar un evento o celebración</p>'); 
        });
        
        $botman->hears('.*que eventos|qué eventos|que tipo de celebraciones|qué tipo de celebraciones|que tipo de eventos|qué tipo de eventos|para que realizan eventos|para qué realizan eventos|para que se realizan eventos|para qué se realizan eventos|Por que motivo se realizan eventos|Por qué motivo se realizan eventos|Por qué motivo se hacen eventos|Por que motivo se hacen eventos|por qué motivo se crean eventos|por que motivo se crean eventos|por qué razon se crean eventos|por que razon se crean eventos|por qué razon se hacen eventos|por que razon se hacen eventos|por qué razon se realizan eventos|por que razon se realizan eventos.* .*inpi|inpi nacajuca.*', function (Botman $bot) {
            $bot->typesAndWaits(1);
            $link='http://127.0.0.1:8000/ControlDivulgacion';
            $bot->reply('<p style="text-align: justify;">Normalmente se realizan eventos culturales para fomentar los valores y celebraciones de los pueblos indígenas de la region, para más informacion en el modulo <strong>Proyectos culturales</strong>: <a href="'.$link.'" target="_blank">'.$link.'</a></p>'); 
        });

        $botman->hears('.*proyectos|proyecto.* .*inpi|inpi nacajuca.*', function (Botman $bot) {
            $bot->typesAndWaits(1);
            $link='http://127.0.0.1:8000/modulos';
            $bot->reply('<p style="text-align: justify;">Puedes informarte sobre nosotros como entidad y lo que realizamos en el modulo <strong>Acerca de nosotros</strong> o en cada uno de nuestros servicios: <a href="'.$link.'" target="_blank">'.$link.'</a></p>'); 
        });

        $botman->hears('.*adios|adiós|bye|¡hasta luego!|hasta luego|¡hasta pronto!|hasta pronto|nos vemos|me voy.*', function (Botman $bot) {
            $bot->typesAndWaits(1);
            $bot->reply("Adios!! Vuelve pronto");
           
        });

        $botman->hears('.*gracias|muchas gracias|muchasgracias.*', function (Botman $bot) {
            $bot->typesAndWaits(1);
            $bot->reply("De nada, es un placer ayudarte");
           
        });

        $botman->hears('.*ok|bueno|entendido|entiendo|bien|me parece bien|esta bien|muy bien.*', function (Botman $bot) {
            $bot->typesAndWaits(1);
            $bot->reply("Si tienes alguna duda escribe '<strong>hola</strong>' para ver el menú o escribela directamente"); 
        });
        /*********************************** Preguntas abiertas ************************************/


        /*********************************** Preguntas del menú ************************************/
        $botman->hears('.*que es|qué es.* .*inpi.*', function (Botman $bot) {
            $bot->typesAndWaits(1);
            $link='http://127.0.0.1:8000/modulos';
            $bot->reply('<p style="text-align: justify;">El Instituto Nacional de los Pueblos Indígenas (INPI) es un organismo descentralizado no sectorizado a alguna secretaría de Estado que forma parte de la Administración Pública Federal en México. Sus funciones son diseñar, ejecutar, coordinar, evaluar las políticas, programas, estrategias y proyectos para el desarrollo de los pueblos indígenas y afromexicanos del país. <br><br>Para más información ingresa al modulo <strong>Acerca de nosotros</strong>: <a href="'.$link.'" target="_blank">'.$link.'</a></p>'); 
        });

        $botman->hears('.*como|cómo|que|qué.* .*contacto|comunico|contactarme|comunicarme|comunicarse.* .*inpi|inpi de nacajuca.*', function (Botman $bot) {
            $bot->typesAndWaits(1);
            $link='http://127.0.0.1:8000/servidor/create';
            $bot->reply('<p style="text-align: justify;">Puedes marcar a los numeros: <br><strong>914 337 81 63 - 914 104 03 26</strong><br>o mandar un correo electrónico a: <br><strong>jbermudez@inpi.gob.mx</strong><br><br>Para más información ingresa al modulo <strong>Contactanos</strong>: <a href="'.$link.'" target="_blank">'.$link.'</a></p>');
        });
      
        $botman->hears('.*registrar.* .*cita.*' , function (Botman $bot) {
            $bot->ask("¿En que servicio quieres registrar tu cita?", function(Answer $answer){
                $ans=$answer->getText();
                if($ans=='derechos de la mujer indigena y afromexicana'){
                    $this->say('Entra a derechos de la mujer paps');
                }
            });
        });
       
        $botman->hears('.*cita.* .*(psicologa|psicóloga|terapeuta|derechos de la mujer|mujer indígena y afromexicana).*' , function (Botman $bot) {
            $link='http://127.0.0.1:8000/modulos/derechos';
            $bot->typesAndWaits(1);
            $bot->reply('<p style="text-align: justify;">Entra al apartado de citas del servicio <strong>Derechos de la mujer indigena y afromexicana</strong> y allí se te indica el procedimiento a seguir: <a href="'.$link.'" target="_blank">'.$link.'</a></p>' );
            
        });

                /*********************************** Preguntas del menú de Derechos************************************/
                $botman->hears('.*que funciones|qué funciones|funciones|qué hace|que hace|que realiza|qué realiza.* .*derechos de la mujer|derechos de la mujer indigena y afromexicana|derechos de la mujer indígena y afromexicana.*', function (Botman $bot) {
                    $bot->typesAndWaits(1);
                    $bot->reply('<p style="text-align: justify;">Promueve el ejercicio efectivo de los derechos de las mujeres indígenas y afromexicanas, a traves de la prevención de la violencia de género y derechos sexuales y reproductivos,además de brindar asesorías y acompañamiento a situaciones de violación de derechos de las mujeres</p>'); 
                });

                $botman->hears('.*Qué necesito para agendar una cita en este servicio|Que necesito para agendar una cita en este servicio.*', function (Botman $bot) {
                    $bot->typesAndWaits(1);
                    $bot->reply('<p style="text-align: justify;"><strong>Ingresar</strong> al apartado de citas presionando el boton de <strong>Citas</strong> para lo cual tienes que haber iniciado sesion en el sitio web, una vez allí lee atentamente "<strong>INFORMACION PARA REGISTRAR TU CITA</strong>" y rellena el formulario segun sea tu caso.</p>'); 
                });

                $botman->hears('.*Cuál es el costo de una asesoria con la psicóloga|Cual es el costo de una asesoria con la psicologa.*', function (Botman $bot) {
                    $bot->typesAndWaits(1);
                    $bot->reply('<p style="text-align: justify;">Las asesorias con la psicóloga no tienen <strong>ningun costo</strong>.</p>'); 
                });

                $botman->hears('.*cuánto tiempo dura la sesion con la promotora de derechos de la mujer indígena y afromexicana|cuanto tiempo dura la sesion con la promotora de derechos de la mujer indígena y afromexicana.*', function (Botman $bot) {
                    $bot->typesAndWaits(1);
                    $bot->reply(''); 
                });

                $botman->hears('.*Qué se realiza en una asesoria con la psicóloga|Que se realiza en una asesoria con la psicologa.*', function (Botman $bot) {
                    $bot->typesAndWaits(1);
                    $bot->reply('<p style="text-align: justify;">Se brinda información y ayuda en cuanto al caso de cada persona y se les dice a qué instancia debería de recurrir.</p>'); 
                });
                /*********************************** Preguntas del menú de Derechos************************************/

                /*********************************** Preguntas del menú de Fomento económico************************************/
                /*$botman->hears('.*.*', function (Botman $bot) {
                    $bot->typesAndWaits(1);
                    $bot->reply(''); 
                });*/
                /*********************************** Preguntas del menú de Fomento económico************************************/

                /*********************************** Preguntas del menú de Proyectos culturales************************************/
                /*$botman->hears('.*.*', function (Botman $bot) {
                    $bot->typesAndWaits(1);
                    $bot->reply(''); 
                });*/
                /*********************************** Preguntas del menú de Proyectos culturales************************************/

                /*********************************** Preguntas del menú de Medicina tradicional************************************/
                /*$botman->hears('.*.*', function (Botman $bot) {
                    $bot->typesAndWaits(1);
                    $bot->reply(''); 
                });*/
                /*********************************** Preguntas del menú de Medicina tradicional************************************/  
                
                /*********************************** Preguntas del menú de Defensoria jurídica************************************/
                /*$botman->hears('.*.*', function (Botman $bot) {
                    $bot->typesAndWaits(1);
                    $bot->reply(''); 
                });*/
                /*********************************** Preguntas del menú de Defensoria jurídica************************************/ 

                /*********************************** Preguntas del menú de PROBIPI************************************/
                /*$botman->hears('.*.*', function (Botman $bot) {
                    $bot->typesAndWaits(1);
                    $bot->reply(''); 
                });*/
                /*********************************** Preguntas del menú de PROBIPI************************************/
        /*********************************** Preguntas del menú ************************************/
        
        /*$botman->hears('{message}', function (Botman $bot, $message) {
            if ($message == 'd') {
                $this->askName($bot);
                
            }else{
                $bot->replay('Lo siento, no entiendo:');
            }  
        });*/

        $botman->listen();
    }




    public function askName($bot)
    {
        $bot->ask('Hola! ¿Cual es tu nombre?', function (Answer $answer) {
            $name = $answer->getText();
            $this->typesAndWaits(1);
            $this->say('Mucho gusto ' . $name);
            $this->say('¿En qué puedo ayudarte?');
        });
    }
}