<?php
require __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/fonctions.php';

use Symfony\Component\Asset\Package;
use Symfony\Component\Asset\VersionStrategy\JsonManifestVersionStrategy;
header('Content-Type: text/html; charset=UTF-8');

$package = new Package(new JsonManifestVersionStrategy(__DIR__.'/public/build/manifest.json'));

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $objet = trim($_POST['objet'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validation
    if (!$nom || !$email || !$objet || !$message) {
        $error = "All fields are mendatory";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email address is bad";
    } elseif (
        preg_match('/[\r\n]/', $email) ||
        preg_match('/[\r\n]/', $objet)
    ) {
        $error = "Wrong choice of letters";
    } else {

        $destinataire = "paul.gilbert@outlook.fr";

        $sujet = "Contact site web : " . $objet;

        $corps = "
        Nouveau message depuis le site web.

        Nom : $nom
        Email : $email

        Message :
        $message
        ";

        $headers = [
            "From" => "gipa9644@gipa9644.odns.fr",
            "Reply-To" => $email,
            "Content-Type" => "text/plain; charset=UTF-8",
            "X-Mailer" => "PHP/" . phpversion()
        ];

        $success = mail(
            $destinataire,
            $sujet,
            $corps,
            $headers
        );

        if (!$success) {
            $error = "There was an error";
        }
    }


}

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="IT assistant Toulouse, Help for your projects,
         website development, advice for organizing your apps and devices, 
         New performance IT connection for disabled people">
         <link rel="icon" href="<?php echo $package->getUrl('public/build/images/digi-thumb.png')?>">
        <meta name="keywords" content="AI dev, fullstack toulouse, IT advice, Development, disabled people">
        <title>Digital services</title>
        <!-- <link rel="icon" href=""> -->
        <link rel="stylesheet" type="text/css" href=<?php echo $package->getUrl('public/build/app.css')?> >
        
        <script src=<?php echo $package->getUrl('public/build/runtime.js')?> defer></script>
        <script src=<?php echo $package->getUrl('public/build/app.js')?> defer></script>
    </head>

    <body>
        
        <header>
            <h1 class="titre">Digital services</h1>
            
            <img class="bandeau-haut" src=<?php echo $package->getUrl('public/build/images/background-top.jpg')?> alt="bandeau-data">
        </header>
        
        
        <main>
            <div class="nav-group">
                <nav> 
                    <img src=<?php echo $package->getUrl('/public/build/images/menu.png')?> alt="Menu">
                    <ul>
                        <li><a class='link-nav' href="#one-word"><div class="ang">One word about what I can do</div><div class="fr">Un mot de ce que je propose</div></a></li>
                        <li><a class='link-nav' href="#mes-references"><div class="ang">Some of my projects</div><div class="fr">Quelques projets</div></a></li>
                        <li><a class='link-nav' href="#technologies"><div class="ang">Technologies I use</div><div class="fr">Les technologies que j'utilise</div></a></li>
                        <li><a class='link-nav' href="#some-pictures-projects"><div class="ang">Some screens</div><div class="fr">Quelques écrans</div></a></li>
                        <li><a class='link-nav' href="#contact">Contact</a></li>
                        <li><a class='link-nav' href="#un-mot-sur-moi"><div class="ang">One word about me</div><div class="fr">Un mot sur moi</div></a></li>
                        <li><div id="switch-button" class="signet link-nav">Fr/eng</div></li>
                        <!-- <li><a href="#ce-que-je-dis-sur-mes-services">What do I propose</a> 
                            <ul>
                                <li>One page website</li>
                                <li>Advice</li>
                                <li>Symfony website</li>
                                <li>Drupal website</li>
                                <li>Wordpress website</li>
                            </ul>
                        </li> -->
                    </ul>
                </nav>
                <div class="progress-container">
                    <div id="myBar" class="progress-bar"></div>
                </div>
            </div>


            <div class="center">
                <div class="largeur-700">
                    <section id="one-word">
                        <h3 class="ang">One word about what I can do</h3>
                        <h3 class="fr">Un mot sur ce que je sais faire, et ce qui m'attire.</h3>
                                <ul>
                                <li><div class="fr">Développeur fullstack à affect devops
                                    <p>J'ai validé des études d'informatique à l'université Paul Sabatier à Toulouse.
                                         J'ai toujours pratiqué le management des systèmes que je développais.
                                    J'aime dans l'IT ce qui est appelé: devops. Le dévops se charge de connecter les pièces du système
                                     d'information entre elles. </p>
                                    <p>C'est à la frontière du hacking, car c'est la part obscure,
                                         faiblement documentée, théorique, et intuitive. Au moins elle l'est pour moi!  </p>
                                    <p>Récemment le développement a vu avec l'IA ses temps de développement réduire, 
                                        et il est possible de développer vos propres applications qu'on aurait eu peine à imaginer avant. 
                                    C'est ici qu'un développeur cultivé et curieux a sa place, en ayant une vision globale des systèmes,
                                     il sait ce qu'il est possible de faire et de le mettre en place.</p>
                                    </div> 
                                    <div class="ang">Dev fullstack oriented Devops. 
                                    <p>I successfully studied IT at university Paul Sabatier at Toulouse. I always practiced management of systems coming through creating websites.
                                    I like what is called in IT: devops. A devops is concerned by connecting pieces of IT together. </p>
                                    <p>It is at the frontier of hacking, because
                                    it is highly underground, low documented and intuitive. At least it is for me!  </p>
                                    <p>Moreover, IA changed development so radically, that you can
                                     imagine and create your entire own software that you could not even imagine before. Since I can do:</p>
                                    </div> 
                                </li>
                                <li><div class="fr">Développement IT.
                                        <p>Je peux faire des pages simples de présentation comme celle-ci, elles peuvent comporter des
                                            fonctionnalités à étudier, comme un tableau de like dans votre boutique, une présentation de 
                                            votre agenda, un formulaire de contact que vous recevez sur votre email, la synthèse de vos 
                                            commentaires google...
                                        </p> 
                                        <p>J'ai fait de nombreux sites et si je devais choisir le CMS que je préfère, ce serait drupal.
                                            C'est un manager de contenu, ce qui veut dire qu'il permet d'organiser de petits articles, 
                                            ils sont entièrement personnalisables, cela peut 
                                            être constitué d'un paragraphe, une image principale, une liste... Vous faites vos règles!
                                            Le contenu est organisé en type de contenus. Cela peut être des recettes, des nouvelles, des projets construits... 
                                            Drupal est un bon éditeur de contenu, mais ses "interactions" sont assez datées.</p> 
                                         <p> Wordpress est aussi un éditeur de contenu mais à une "face" visible plus moderne, 
                                            et est plus facile à utiliser par l'utilisateur. Je dois dire qu'un bon développement 
                                            pour un éditeur de contenu,
                                            est quelque chose que l'utilisateur peut utiliser facilement, et mon expérience est 
                                            que cela n'est pas facile.
                                            Il y a des choses que je ferais différemment. Mais je considère qu'il faut accompagner 
                                            les premiers mois de la livraison
                                            d'un site intensément.</p> 
                                           
                                    </div>
                                    <div class="ang">IT development.
                                        <p>I can make single page presentation, that show your skills, your comments on google.
                                            Your schedule... 
                                        </p>
                                        <p>I have made many websites and if I had to choose what I like best, It would be drupal. It 
                                            is a web content manager, means it manages small articles that you make. They are fully customisable. 
                                            It can be a paragraph, a main picture. You make your rules. Once again it is fully customisable,
                                            the content is organized 
                                            with content type. It can be recipes, hot news, projects you made. 
                                            Drupal is a great backend,
                                            and the front is rather old school.</p> 
                                            <p> Wordpress is also a content manager, but has a front more customisable.
                                                It is slower and more user friendly 
                                            for editing content. I must say that a good developpment concerning content manager is
                                            something that the user can modify, and my experience
                                            is that it is not easy to make. At least to look after a change an
                                            inexperienced user make as nice as when the website was delivered.</p>  
                                            <p>Now that I know that this is a critical point I would do things differently.</p>  
                                        </p>
                                        <p> I am also used to make symfony websites. They can take very different aspects, 
                                            but I used this backend framework
                                            to do ticket like apps.
                                        </p>
                                    </div>
                                </li>
                            
                                <li><div class="fr">
                                    Conseils sur le management de réseau digital.
                                    <p> Je suis passionné par connecter les gens grâce à l'IT
                                        Les téléphones, et les ordinateurs, fonctionnent souvent avec des systèmes d'exploitation d'auteurs
                                         différents et peuvent être difficiles à gérer. Si vous vous souciez de sauvegarder vos photos,
                                          informations de contact, ou notes. Je peux vous aider en mettant au point des scripts
                                           de transfert d'un format à un autre, ou simplement en vous conseillant.
                                    </p>
                                </div>
                                    <div class="ang">Advice about digital network.
                                    <p>Once again I like to listen to people, and connecting them through IT.
                                        Managing phone and computer, often with different OS can be a headache. If you worry about saving pictures,
                                    contact details, or notes I could be your man. Making scripts to transfer one format to another can be a game changer.</p>
                                </div>
                                </li>
                                <li><div class="fr">Equipement de la maison, pour les personnes âgées, ou les handicapés.
                                    <p><a class="link" href="https://www.youtube.com/watch?v=_-nV3CUIixc&t=472s">Il aide sa mère qui souffre d'Alzheimer</a> 
                                    J'ai été profondément touché par ce témoignage, cet homme aide sa mère en développant une interface complète via l'IA.
                                    J'utilise déjà l'IA pour mon travail, et je suis habitué aux réseaux de haute technologie. C'est un pas également que je fais vers le dévops.
                                    </p>
                                </div>
                                <div class="ang">Housing setup for disabled or elder people.
                                    <p><a class="link" href="https://www.youtube.com/watch?v=_-nV3CUIixc&t=472s">He helps his mother with her Alzheimer's disease</a> 
                                    I was deeply concerned with this testimony. He describes,
                                    how he develops an entire ecosystem to communicate with his mother, using AI. As I use it to do my work, and I maintain
                                the websites I developed, I am used to high technology networks. Here it is a true step to embrace devops, which is what I love.
                                    </p>
                                </div>
                                </li>
                                </ul>
                    </section>
                </div>
            </div>

            <div class="container">
                <img class="image-milieu" src=<?php echo $package->getUrl('public/build/images/fondsite6_edited1.png')?> alt="bandeau-data">
                <div id="bar-mouvante1" class="mybar2"></div>
            </div>
            
            <div class="center">
                <div class="largeur-700">
                    <section id="mes-references">
                        <h3><div class="ang">Some of my projects</div><div class="fr">Quelques-uns de mes projets</div></h3>
                        <ul>
                            <li><div class="ang">Mask subnet calculator
                                <p>At humans connexion, I developed using javascript a subnet calculator.</p>
                                <a class="link" target="_blank" href="https://www.data-expertise.com/calculateur/index.php">IP calculator</a></div>
                                <div class="fr">Calculateur de masques réseau
                                    <p>À Humans connexion, j'ai développé un calculateur de masques réseau.</p>
                                    <a class="link" target="_blank" href="https://www.data-expertise.com/calculateur/index.php">Calculateur IP</a>
                                    
                                </div>
                            </li>
                            <li>
                                <div class="ang">Intranet of humans connexion
                                    <p>At humans connexion, I also develloped an intranet. Its features were 
                                        showing of several links used by employees. Ability to make and submit surveys.
                                        Showing birthdays.  
                                    </p>
                                </div>
                                <div class="fr">Intranet de humans connexion
                                    <p>À Humans connexion j'ai développé un intranet. Ces fonctions étaient 
                                        présentation de liens d'outils utilisés par les employés. Création de sondages.
                                        Présentation des anniversaires.  
                                    </p>
                                </div>
                            </li>
                            <li><div class="ang">Showcase websites</div><div class="fr">Sites vitrines</div>
                                <ul>
                                    <li>Sortie de crise (wordpress)</li>
                                    <li>Antiphona (wordpress)
                                        <div class="ang"><p>Including an event manager. Made with ajax pagination.</p></div>
                                        <div class="fr"><p>Incluant un event manager. Fait avec une pagination ajax.</p></div>
                                        <a class="link" target="_blank" href="https://ensemble-antiphona.org/">Antiphona</a>
                                    </li>
                                    <li>INRAE ODR (drupal)
                                        <div class="ang"><p>The website has features of content management</p></div>
                                        <div class="fr">Le site a des fonctionnalités de management de contenu.</div>
                                    </li>
                                </ul>
                            </li>
                            <li><div class="ang">INRAE ODR web platform to handle demands of researchers
                                <p>ODR researchers, can follow the statement of a demand, including commenting,
                                    submitting answers, a search engine and statistics.</p></div>
                                    <div class="fr">Plateforme web INRAE ODR pour manager les demandes de chercheurs.
                                        <p>Les chercheurs de l'ODR, peuvent suivre le statut d'une demande. Incluant des commentaires,
                                            des réponses, un moteur de recherche et des statistiques.
                                        </p>
                                    </div>
                            </li>
                            <li><div class="ang">INRAE ODR web platform to publish data about crops
                                    <p>In order to publish data about the kinds of crops that are settled on land,
                                        I made a tool to present the numbers.    
                                        
                                    </p><a class="link" target="_blank" href="https://www.youtube.com/watch?v=V1_lQoo8bKo">Presentation of the work I made for ODR</a>
                                </div>
                                <div class="fr"><p>La plateforme web de l'inrae destinée à publier des statistiques à propos
                                    de types de cultures, ou des subventions de la Politique Agricole Commune (PAC)</p>
                                    <a class="link" target="_blank" href="https://www.youtube.com/watch?v=V1_lQoo8bKo">Vidéo de présentation</a>
                                </div>
                            </li>
                            <li>
                                <div class="ang">Website Atlas of plans
                                    <p>I extended and refactored, the original code of the game. And maintained the website</p>
                                </div>
                                <div class="fr">Site Atlas of plans
                                    <p>J'ai étendu et refactorisé le code original du jeu. Je maintiens le site.</p>
                                </div>
                                <a class="link" target="_blank" href="https://atlasofplans.com/">Atlas of plans</a>
                            </li> 
                            <li>Preeesents.fr
                                <div class="ang"><p>I developped a platform to interact about wishes for christmas.</p></div>
                                <div class="fr"><p>J'ai développé une plateforme pour interagir autour de souhaits pour Noël</p></div>
                                <a class="link" target="_blank" href="https://preeesents.fr/">Preeesents</a> 
                            </li>     
                        </ul>
                    </section>
                </div>
            </div>

            <div class="container">
                <img class="image-milieu" src=<?php echo $package->getUrl('public/build/images/fondsite6_edited7.png')?> alt="bandeau-data">
                <div id="bar-mouvante2" class="mybar2"></div>
            </div>
            
            <div class="center">
                <div class="largeur-700">
                    <section id="technologies">
                        <h3><div class="ang">Technology I use</div><div class="fr">Les technologies:</div></h3>
                        <ul>
                            <li>Html5, Sass, SCSS, Css</li>
                            <li>Wordpress, Drupal, Symfony, Django</li>
                            <li>PostgresSql, Mysql</li>
                            <li>Docker, Git</li>
                            <li>O2switch</li>
                            <li>windows, linux</li>
                            <li>IOS, android</li>
                        </ul>
                    </section>
                </div>
            </div>

            <div class="container">
                <img class="image-milieu" src=<?php echo $package->getUrl('public/build/images/fondsite6_edited3.png')?> alt="bandeau-data">
                <div id="bar-mouvante3" class="mybar2"></div>
            </div>
            
            <div class="center">
                    <!-- slider -->  
                    <section id="some-pictures-projects">
                        <h3><div class="ang">Some pictures of my projects:</div><div class="fr">Quelques screens de mes projets:</div></h3>
                        <div  class="scroll-container">
                            <div class="slide"><img src="<?php echo $package->getUrl('public/build/images/1.png')?>" alt=""></div>
                            <div class="slide"><img src="<?php echo $package->getUrl('public/build/images/2.png')?>" alt=""></div>
                            <div class="slide"><img src="<?php echo $package->getUrl('public/build/images/3.png')?>" alt=""></div>
                            <div class="slide"><img src="<?php echo $package->getUrl('public/build/images/4.png')?>" alt=""></div>
                            <div class="slide"><img src="<?php echo $package->getUrl('public/build/images/6.png')?>" alt=""></div>
                            <div class="slide"><img src="<?php echo $package->getUrl('public/build/images/7.png')?>" alt=""></div>
                            <div class="slide"><img src="<?php echo $package->getUrl('public/build/images/8.png')?>" alt=""></div>
                            <div class="slide"><img src="<?php echo $package->getUrl('public/build/images/9.png')?>" alt=""></div>
                            <div class="slide"><img src="<?php echo $package->getUrl('public/build/images/10.png')?>" alt=""></div>
                            <div class="slide"><img src="<?php echo $package->getUrl('public/build/images/11.png')?>" alt=""></div>
                            <div class="slide"><img src="<?php echo $package->getUrl('public/build/images/12.png')?>" alt=""></div>
                            <div class="slide"><img src="<?php echo $package->getUrl('public/build/images/13.png')?>" alt=""></div>
                        </div>
                    </section>
            </div>

            <div class="container">
                <img class="image-milieu" src=<?php echo $package->getUrl('public/build/images/fondsite6_edited4.png')?> alt="bandeau-data">
                <div id="bar-mouvante4" class="mybar2"></div>
            </div>
            
            
            <div class="center">
                <div class="largeur-700">
                  
                    <section id="contact">
                        <h3><div class="ang">Write to me</div><div class="fr">Écrivez-moi</div></h3>
                        <form method="POST">

                            <?php if ($success): ?>
                                <p class="success ang">Your message has been sent.</p>
                                <p class="success fr">Votre message a été envoyé.</p>
                            <?php endif; ?>

                            <?php if ($error): ?>
                                <p class="error"><?= htmlspecialchars($error) ?></p>
                            <?php endif; ?>

                            <label><div class="ang">Name and nickname:</div><div class="fr">Nom et prénom:</div></label>
                            <input type="text" name="nom" required>

                            <label><div class="ang">Email address</div><div class="fr">Adresse Mail:</div></label>
                            <input type="email" name="email" required>

                            <label><div class="ang">Object</div><div class="fr">Objet</div></label>
                            <input type="text" name="objet" required>

                            <label><div class="ang">Your message</div><div class="fr">Votre message</div></label>
                            <textarea name="message" required></textarea>

                            <button type="submit"><div class="ang">Send</div><div class="fr">Envoyer</div></button>

                        </form>
                    </section>
                </div>
            </div>

            <div class="container">
                <img class="image-milieu" src=<?php echo $package->getUrl('public/build/images/fondsite6_edited5.png')?> alt="bandeau-data">
                <div id="bar-mouvante5" class="mybar2"></div>
            </div>
            
            <div class="center">
                <div class="largeur-700">
                    <section id="un-mot-sur-moi">
                        <img class="image-moi" src="<?php echo $package->getUrl('public/build/images/IMG_1989.jpg')?>" alt="">
                        <h3>
                            <div class="ang">One word about me:</div><div class="fr">Un mot sur moi:</div></h3>
                                
                            <div class="ang"><p>I Was graduated as architect in 2012, and worked in some offices well knowed.
                            In 2019, as my experiences in housing development were poored, I decided
                            to give my profile a more technical dimension and was student at university
                            Paul Sabatier in computer technology. Since, I got five years of experience working for humans connexion or INRAE.</p>

                            <p>I focus on the development of websites with frameworks, like
                            symfony wordpress and drupal. My experience at inrae was interesting,
                            since she took a more independent dimension, like proposing initiatives
                            for the network. </p>

                            <p>I have developped many sites with symfony 6.4. And always participated to their deployment,
                            if not deploying them. I have at humans connexion, begun to implicate myself into tasks of
                            maintenance, like handling errors registered with google tools. At inrae, i have confirmed my
                            faculties of a more technical computer scientist. </p>

                            <p>These experiences give me an accurate profile of fullstack developer, 
                            and the ability to work on my own. Since I have practiced different sides of web 
                            development practices.</p>
                        </div>
                        <div class="fr">
                            <p>J'ai été diplômé en architecture en 2012, et ai travaillé dans des cabinets renommés.
                                En 2019, comme mes expériences dans le développement de projets étaient pauvres, j'ai décidé
                                de donner à mon profil une dimension technique. J'ai suivi un IUT d'informatique.
                                Depuis j'ai cinq ans d'expérience en ayant travaillé pour Humans connexion ou l'Inrae.
                            </p>
                            <p>Je me concentre sur le développement de sites avec des frameworks comme symfony, wordpress ou drupal.
                                Mon expérience à l'inrae était intéressante. J'ai proposé de nombreuses initiatives impliquant la compréhension
                                des objectifs de développement, des capacités de l'équipe informatique. 
                            </p>
                            <p>
                                J'ai développé de nombreux sites en utilisant symfony 6.4. J'ai toujours participé à leur déploiement voire
                                les déployer moi-même. J'ai à Humans connexion, commencé à m'impliquer, dans les tâches de maintenance. Comme l'analyse 
                                d'erreurs remontées par le management google. À l'Inrae, j'ai également participé à la maintenance du système d'information.
                                Cette expérience confirme une dimension de mon profil, plus devops.
                            </p>
                        </div>    

                    </section>
                </div>
            </div>
            <div class="container">
                <img class="image-milieu" src=<?php echo $package->getUrl('public/build/images/fondsite6_edited6.png')?> alt="bandeau-data">
                <div id="bar-mouvante6" class="mybar2"></div>
            </div>
        </main>
        <footer>

        </footer>
    </body>

</html>
