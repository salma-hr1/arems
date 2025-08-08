<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* home/index.html.twig */
class __TwigTemplate_8486cf2b311cd8487c0125709a282128 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 2
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 2);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Ramsar Tunisie - Protection des zones humides";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 7
        yield "    <!-- Hero Section -->
    <section class=\"hero-section position-relative overflow-hidden\">
        <div class=\"hero-background\" style=\"background-image: url('";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/background.jpeg"), "html", null, true);
        yield "')\"></div>
        <div class=\"container h-100\">
            <div class=\"row h-100 align-items-center\">
                <div class=\"hero-content text-white col-lg-8 mx-auto text-center\">
                    <h1 class=\"display-3 fw-bold mb-4 animate__animated animate__fadeInDown\">Explorez le patrimoine naturel tunisien</h1>
                    <p class=\"lead mb-5 fs-3 animate__animated animate__fadeIn animate__delay-1s\">Découvrez les zones humides remarquables de Sebkha Halk El Menzel et Oued El Sebou</p>
                    <div class=\"animate__animated animate__fadeInUp animate__delay-1s\">
                        <a href=\"#biodiversite\" class=\"btn btn-success btn-lg px-4 me-2 me-md-3 rounded-pill\">Découvrir</a>
                        <a href=\"#actions\" class=\"btn btn-outline-light btn-lg px-4 rounded-pill\">Nos actions</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Weather Alert -->
    <div class=\"weather-alert alert alert-info d-flex align-items-center mb-0\">
        <div class=\"container\">
            <div class=\"row align-items-center\">
                <div class=\"col-md-10\">
                    <div class=\"d-flex flex-wrap align-items-center\">
                        <div class=\"weather-icon me-3 fs-2 text-warning\">
                            <i class=\"fas fa-sun\"></i>
                        </div>
                        <div>
                            <h5 class=\"alert-heading mb-1 d-inline-block me-3\">Conditions météo actuelles</h5>
                            <div class=\"weather-data d-inline-block\">
                                <span class=\"me-3\"><i class=\"fas fa-temperature-high me-1\"></i> <span id=\"weatherTemp\">24°C</span></span>
                                <span class=\"me-3\"><i class=\"fas fa-wind me-1\"></i> <span id=\"weatherWind\">12 km/h</span></span>
                                <span><i class=\"fas fa-tint me-1\"></i> <span id=\"weatherHumidity\">65%</span></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class=\"col-md-2 text-md-end\">
                    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Biodiversity Section -->
    <section id=\"biodiversite\" class=\"py-7 bg-light-green\">
        <div class=\"container\">
            <div class=\"section-header text-center mb-6\">
                <span class=\"section-badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill mb-3 d-inline-block\">Nature</span>
                <h2 class=\"section-title display-4 fw-bold mb-3\">Biodiversité</h2>
                <p class=\"section-subtitle text-muted fs-5\">Découvrez la richesse écologique de nos sites Ramsar</p>
                <div class=\"divider mx-auto bg-success bg-opacity-25\"></div>
            </div>

            <div class=\"row g-4\">
                ";
        // line 61
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["categories"]) || array_key_exists("categories", $context) ? $context["categories"] : (function () { throw new RuntimeError('Variable "categories" does not exist.', 61, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["cat"]) {
            // line 62
            yield "                    <div class=\"col-md-6 col-lg-4\">
                        <div class=\"category-card card h-100 shadow-sm border-0 overflow-hidden transition-all\">
                            <div class=\"card-img-container ratio ratio-16x9\">
                                <img src=\"";
            // line 65
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("/images/" . CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "image", [], "any", false, false, false, 65))), "html", null, true);
            yield "\" class=\"card-img-top\" alt=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "nom", [], "any", false, false, false, 65), "html", null, true);
            yield "\" loading=\"lazy\">
                            </div>
                            <div class=\"card-body position-relative\">
                                <div class=\"d-flex align-items-center mb-3\">
                                    <div class=\"icon-box bg-success bg-opacity-10 text-success rounded-circle me-3\">
                                        <i class=\"fas fa-leaf\"></i>
                                    </div>
                                    <h3 class=\"h5 mb-0\">";
            // line 72
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "nom", [], "any", false, false, false, 72), "html", null, true);
            yield "</h3>
                                </div>
                                <a href=\"";
            // line 74
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("categorie_detail", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "slug", [], "any", false, false, false, 74)]), "html", null, true);
            yield "\" class=\"stretched-link\"></a>
                                <div class=\"d-flex align-items-center text-success fw-bold\">
                                    Explorer
                                    <i class=\"fas fa-arrow-right ms-2\"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                ";
            $context['_iterated'] = true;
        }
        // line 82
        if (!$context['_iterated']) {
            // line 83
            yield "                    <div class=\"col-12\">
                        <div class=\"alert alert-info text-center py-4\">Aucune catégorie disponible actuellement</div>
                    </div>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['cat'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 87
        yield "            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id=\"about\" class=\"py-7 bg-dark text-white position-relative\">
        <div class=\"bg-pattern\"></div>
        <div class=\"container position-relative\">
            <div class=\"row align-items-center\">
                <div class=\"col-lg-6 mb-5 mb-lg-0 pe-lg-5\">
                    <span class=\"section-badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill mb-3 d-inline-block\">Mission</span>
                    <h2 class=\"display-4 fw-bold mb-4\">Notre engagement pour la préservation</h2>
                    <div class=\"about-content fs-5\">
                        <p class=\"lead mb-4\">Dans le cadre du projet de développement du tourisme écologique pour la préservation de la biodiversité à Sebkha Halk El Menzel et Oued Essoud.</p>
                        <ul class=\"list-unstyled mb-4\">
                            <li class=\"mb-3 d-flex\">
                                <div class=\"icon-box-sm bg-success bg-opacity-10 text-success rounded-circle flex-shrink-0 me-3\">
                                    <i class=\"fas fa-check\"></i>
                                </div>
                                <span>Évaluer l'impact du tourisme sur ces sites naturels</span>
                            </li>
                            <li class=\"mb-3 d-flex\">
                                <div class=\"icon-box-sm bg-success bg-opacity-10 text-success rounded-circle flex-shrink-0 me-3\">
                                    <i class=\"fas fa-check\"></i>
                                </div>
                                <span>Déterminer leur capacité d'accueil</span>
                            </li>
                            <li class=\"d-flex\">
                                <div class=\"icon-box-sm bg-success bg-opacity-10 text-success rounded-circle flex-shrink-0 me-3\">
                                    <i class=\"fas fa-check\"></i>
                                </div>
                                <span>Promouvoir des activités respectueuses de l'environnement</span>
                            </li>
                        </ul>
                        <a href=\"";
        // line 121
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("about");
        yield "\" class=\"btn btn-outline-light rounded-pill px-4 mt-2\">En savoir plus</a>
                    </div>
                </div>
                <div class=\"col-lg-6\">
                    <div class=\"video-container rounded-3 overflow-hidden shadow-lg\">
                        <div class=\"ratio ratio-16x9\">
                            <iframe src=\"https://www.youtube.com/embed/cdUBMjCfMuA\" allowfullscreen class=\"rounded-3\"></iframe>
                        </div>
                        <div class=\"video-overlay d-flex align-items-center justify-content-center\">
                            <div class=\"play-button rounded-circle bg-success d-flex align-items-center justify-content-center\">
                                <i class=\"fas fa-play text-white\"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Eco Dashboard -->
    <section class=\"py-5 bg-light\">
        <div class=\"container\">
            <div class=\"eco-dashboard bg-white rounded-4 shadow-sm p-4 p-md-5\">
                <div class=\"row align-items-center mb-4\">
                    <div class=\"col-md-6\">
                        <h3 class=\"mb-0\"><i class=\"fas fa-chart-line text-success me-2\"></i>Indicateurs écologiques</h3>
                    </div>
                    <div class=\"col-md-6 text-md-end\">
                        <small class=\"text-muted\">Mis à jour: 15/06/2023</small>
                    </div>
                </div>
                
                <div class=\"row g-4\">
                    <div class=\"col-md-6\">
                        <div class=\"p-4 bg-light rounded-3 h-100\">
                            <h5 class=\"d-flex align-items-center mb-3\">
                                <i class=\"fas fa-tint text-info me-2\"></i> Qualité de l'eau
                            </h5>
                            <div class=\"progress mb-3\" style=\"height: 10px;\">
                                <div class=\"progress-bar bg-info\" role=\"progressbar\" style=\"width: 85%\"></div>
                            </div>
                            <div class=\"d-flex justify-content-between small text-muted\">
                                <span>Mauvaise</span>
                                <span>Excellente</span>
                            </div>
                        </div>
                    </div>
                    <div class=\"col-md-6\">
                        <div class=\"p-4 bg-light rounded-3 h-100\">
                            <h5 class=\"d-flex align-items-center mb-3\">
                                <i class=\"fas fa-biohazard text-success me-2\"></i> Biodiversité
                            </h5>
                            <div class=\"progress mb-3\" style=\"height: 10px;\">
                                <div class=\"progress-bar bg-success\" role=\"progressbar\" style=\"width: 72%\"></div>
                            </div>
                            <div class=\"d-flex justify-content-between small text-muted\">
                                <span>Faible</span>
                                <span>Élevée</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class=\"alert alert-warning mt-4 mb-0\">
                    <i class=\"fas fa-exclamation-triangle me-2\"></i> Niveau d'eau inférieur de 15% à la moyenne saisonnière
                </div>
            </div>
        </div>
    </section>
  <!-- Actions Section -->
    <section id=\"actions\" class=\"py-7 bg-white\">
        <div class=\"container\">
            <div class=\"section-header text-center mb-6\">
                <span class=\"section-badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill mb-3 d-inline-block\">Engagement</span>
                <h2 class=\"section-title display-4 fw-bold mb-3\">Nos actions de conservation</h2>
                <p class=\"section-subtitle text-muted fs-5\">Découvrez nos initiatives pour préserver l'environnement</p>
                <div class=\"divider mx-auto bg-success bg-opacity-25\"></div>
            </div>

            <div class=\"row g-4\">
                ";
        // line 201
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["actions"]) || array_key_exists("actions", $context) ? $context["actions"] : (function () { throw new RuntimeError('Variable "actions" does not exist.', 201, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["action"]) {
            // line 202
            yield "                    <div class=\"col-md-6 col-lg-3\">
                        <div class=\"action-card card h-100 border-0 shadow-sm transition-all\">
                            <div class=\"card-img-container\">
                                <img src=\"";
            // line 205
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("/images/" . CoreExtension::getAttribute($this->env, $this->source, $context["action"], "image", [], "any", false, false, false, 205))), "html", null, true);
            yield "\" class=\"card-img-top\" alt=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["action"], "titre", [], "any", false, false, false, 205), "html", null, true);
            yield "\">
                            </div>
                            <div class=\"card-body text-center px-3 py-4\">
                                <h3 class=\"h5 card-title fw-bold\">";
            // line 208
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["action"], "titre", [], "any", false, false, false, 208), "html", null, true);
            yield "</h3>
                                <p class=\"card-text text-muted small\">";
            // line 209
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(CoreExtension::getAttribute($this->env, $this->source, $context["action"], "description", [], "any", false, false, false, 209)), "truncate", [100, "..."], "method", false, false, false, 209), "html", null, true);
            yield "</p>
                            </div>
                            <div class=\"card-footer bg-transparent border-0 text-center pb-4 pt-0\">
                                <a href=\"";
            // line 212
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("action_detail", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["action"], "slug", [], "any", false, false, false, 212)]), "html", null, true);
            yield "\" class=\"btn btn-outline-success btn-sm px-3\">Voir détails</a>
                            </div>
                        </div>
                    </div>
                ";
            $context['_iterated'] = true;
        }
        // line 216
        if (!$context['_iterated']) {
            // line 217
            yield "                    <div class=\"col-12\">
                        <div class=\"alert alert-info text-center py-4\">Aucune action disponible actuellement</div>
                    </div>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['action'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 221
        yield "            </div>
        </div>
    </section>

    <section id=\"sentiers\" class=\"py-7 bg-light\">
        <div class=\"container\">
            <div class=\"section-header text-center mb-6\">
                <span class=\"section-badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill mb-3 d-inline-block\">Découverte</span>
                <h2 class=\"section-title display-4 fw-bold mb-3\">Sentiers écologiques</h2>
                <p class=\"section-subtitle text-muted fs-5\">Explorez nos parcours naturels guidés</p>
                <div class=\"divider mx-auto bg-success bg-opacity-25\"></div>
            </div>

            <div class=\"row g-4 justify-content-center\">
                ";
        // line 235
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["trails"]) || array_key_exists("trails", $context) ? $context["trails"] : (function () { throw new RuntimeError('Variable "trails" does not exist.', 235, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["trail"]) {
            // line 236
            yield "                    <div class=\"col-md-6 col-lg-4\">
                        <div class=\"trail-card card h-100 shadow-sm overflow-hidden transition-all\">
                            <div class=\"card-img-container ratio ratio-16x9\">
                                <img src=\"";
            // line 239
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("/images/" . CoreExtension::getAttribute($this->env, $this->source, $context["trail"], "image", [], "any", false, false, false, 239))), "html", null, true);
            yield "\" class=\"card-img-top\" alt=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["trail"], "nom", [], "any", false, false, false, 239), "html", null, true);
            yield "\" loading=\"lazy\">
                                <span class=\"badge position-absolute top-0 start-0 m-3 bg-";
            // line 240
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::lower($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["trail"], "difficulte", [], "any", false, false, false, 240)), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["trail"], "difficulte", [], "any", false, false, false, 240), "html", null, true);
            yield "</span>
                            </div>
                            <div class=\"card-body\">
                                <h3 class=\"h5 card-title\">";
            // line 243
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["trail"], "nom", [], "any", false, false, false, 243), "html", null, true);
            yield "</h3>
                                <div class=\"trail-meta d-flex flex-wrap gap-2 mb-3\">
                                    <span class=\"badge bg-light text-dark\"><i class=\"far fa-clock me-1\"></i> ";
            // line 245
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["trail"], "duree", [], "any", false, false, false, 245), "html", null, true);
            yield "</span>
                                </div>
                                <p class=\"card-text\">";
            // line 247
            yield CoreExtension::getAttribute($this->env, $this->source, $context["trail"], "resume", [], "any", false, false, false, 247);
            yield "</p>
                                <ul class=\"trail-points list-unstyled mb-4\">
                                    ";
            // line 249
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["trail"], "points", [], "any", false, false, false, 249), 0, 3));
            foreach ($context['_seq'] as $context["_key"] => $context["point"]) {
                // line 250
                yield "                                        <li class=\"mb-2\">
                                            <i class=\"fas fa-map-marker-alt text-success me-2\"></i> ";
                // line 251
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["point"], "titre", [], "any", false, false, false, 251), "html", null, true);
                yield "
                                        </li>
                                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['point'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 254
            yield "                                </ul>
                            </div>
                            <div class=\"card-footer bg-transparent border-0 pt-0\">
                                ";
            // line 257
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["trail"], "slug", [], "any", false, false, false, 257)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 258
                yield "                                    <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("parcours_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["trail"], "slug", [], "any", false, false, false, 258)]), "html", null, true);
                yield "\" class=\"btn btn-success w-100 rounded-pill\">
                                        Découvrir ce sentier <i class=\"fas fa-arrow-right ms-2\"></i>
                                    </a>
                                ";
            } else {
                // line 262
                yield "                                    <button class=\"btn btn-secondary w-100 rounded-pill\" disabled>Page indisponible</button>
                                ";
            }
            // line 264
            yield "                            </div>
                        </div>
                    </div>
                ";
            $context['_iterated'] = true;
        }
        // line 267
        if (!$context['_iterated']) {
            // line 268
            yield "                    <div class=\"col-12\">
                        <div class=\"alert alert-info text-center py-4\">Aucun sentier disponible actuellement</div>
                    </div>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['trail'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 272
        yield "            </div>
        </div>
    </section>
    <section id=\"partenaires\" class=\"py-7 bg-white\">
        <div class=\"container\">
            <div class=\"section-header text-center mb-6\">
                <span class=\"section-badge bg-warning bg-opacity-10 text-warning px-3 py-1 rounded-pill mb-3 d-inline-block\">Collaboration</span>
                <h2 class=\"section-title display-4 fw-bold mb-3\">Nos partenaires</h2>
                <p class=\"section-subtitle text-muted fs-5\">Ils nous soutiennent dans notre mission</p>
                <div class=\"divider mx-auto bg-warning bg-opacity-25\"></div>
            </div>
    <!-- Partners Section -->
    <div class=\"partners-carousel\">
        <div class=\"partners-track\">
            ";
        // line 286
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["partenaires"]) || array_key_exists("partenaires", $context) ? $context["partenaires"] : (function () { throw new RuntimeError('Variable "partenaires" does not exist.', 286, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["partenaire"]) {
            // line 287
            yield "                <div class=\"partner-item\">
                    <img src=\"";
            // line 288
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("/images/" . CoreExtension::getAttribute($this->env, $this->source, $context["partenaire"], "logo", [], "any", false, false, false, 288))), "html", null, true);
            yield "\" 
                        alt=\"";
            // line 289
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["partenaire"], "nom", [], "any", false, false, false, 289), "html", null, true);
            yield "\" 
                        loading=\"lazy\">
                </div>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['partenaire'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 293
        yield "
            ";
        // line 295
        yield "            ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["partenaires"]) || array_key_exists("partenaires", $context) ? $context["partenaires"] : (function () { throw new RuntimeError('Variable "partenaires" does not exist.', 295, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["partenaire"]) {
            // line 296
            yield "                <div class=\"partner-item\">
                    <img src=\"";
            // line 297
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("/images/" . CoreExtension::getAttribute($this->env, $this->source, $context["partenaire"], "logo", [], "any", false, false, false, 297))), "html", null, true);
            yield "\" 
                        alt=\"";
            // line 298
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["partenaire"], "nom", [], "any", false, false, false, 298), "html", null, true);
            yield "\" 
                        loading=\"lazy\">
                </div>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['partenaire'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 302
        yield "        </div>
    </div>
    </section>
    <!-- CTA Section -->
    <section class=\"py-6 bg-success text-white\">
        <div class=\"container\">
            <div class=\"row align-items-center\">
                <div class=\"col-lg-8 mb-4 mb-lg-0\">
                    <h2 class=\"h1 mb-3\">Prêt à nous rejoindre dans cette aventure écologique ?</h2>
                    <p class=\"lead mb-0 opacity-75\">Ensemble, protégeons les zones humides de Tunisie pour les générations futures.</p>
                </div>
                <div class=\"col-lg-4 text-lg-end\">
                    <a href=\"";
        // line 314
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("contact");
        yield "\" class=\"btn btn-light btn-lg px-4 rounded-pill me-3\">Nous contacter</a>
                </div>
            </div>
        </div>
    </section>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 321
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 322
        yield "    ";
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
    <style>
        :root {
            --bs-success-rgb: 25, 135, 84;
            --bs-warning-rgb: 255, 193, 7;
            --bs-light-green: #f8fbf8;
        }
        
        /* Global Styles */
        body {
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
        }
        
        .py-6 {
            padding-top: 5rem;
            padding-bottom: 5rem;
        }
        
        .py-7 {
            padding-top: 6rem;
            padding-bottom: 6rem;
        }
        
        .bg-light-green {
            background-color: var(--bs-light-green);
        }
        
        /* Section Headers */
        .section-header {
            position: relative;
            margin-bottom: 3rem;
        }
        
        .section-badge {
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        
        .section-title {
            position: relative;
        }
        
        .section-subtitle {
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .divider {
            width: 80px;
            height: 3px;
            opacity: 0.5;
        }
        
        /* Hero Section */
        .hero-section {
            height: 90vh;
            min-height: 650px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            z-index: 0;
        }
        
        .hero-background::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.3) 100%);
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero-content h1 {
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        
        /* Weather Alert */
        .weather-alert {
            border-radius: 0;
            border: none;
            padding: 1rem;
        }
        
        .weather-icon {
            min-width: 40px;
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .card-img-container {
            overflow: hidden;
        }
        
        .ratio-16x9 {
            aspect-ratio: 16 / 9;
        }
        
        .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .category-card:hover .card-img-top,
        .action-card:hover .card-img-top,
        .trail-card:hover .card-img-top {
            transform: scale(1.05);
        }
        
        .transition-all {
            transition: all 0.3s ease;
        }
        
        .category-card:hover,
        .action-card:hover,
        .trail-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 1rem 3rem rgba(0,0,0,0.1) !important;
        }
        
        /* Icon boxes */
        .icon-box {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .icon-box-sm {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
        }
        
        /* Badges */
        .bg-facile { background-color: #28a745 !important; }
        .bg-moyen { background-color: #ffc107 !important; color: #000 !important; }
        .bg-difficile { background-color: #dc3545 !important; }
        
        /* About section */
        .bg-dark {
            background-color: #1a1a1a !important;
        }
        
        .bg-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.03;
            background-image: url(\"data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.4'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E\");
        }
        
        /* Video container */
        .video-container {
            position: relative;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 1rem 3rem rgba(0,0,0,0.2);
        }
        
        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.2);
            z-index: 1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .video-container:hover .video-overlay {
            opacity: 1;
        }
        
        .play-button {
            width: 70px;
            height: 70px;
            background: var(--bs-success);
            transition: all 0.3s ease;
        }
        
        .video-container:hover .play-button {
            transform: scale(1.1);
        }
        
        /* Eco Dashboard */
        .eco-dashboard {
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        /* Partners slider */
.partners-carousel {
    overflow: hidden;
    white-space: nowrap;
    background: #fff;
    padding: 20px 0;
}

.partners-track {
    display: flex;
    animation: scroll 20s linear infinite;
}

.partner-item {
    flex: 0 0 auto;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 0 30px;
}

.partner-item img {
    max-height: 80px;
    width: auto;
    display: block;
    filter: grayscale(100%);
    transition: filter 0.3s ease;
}

.partner-item img:hover {
    filter: grayscale(0%);
}

@keyframes scroll {
    from {
        transform: translateX(0);
    }
    to {
        transform: translateX(-50%);
    }
}


        
        .partner-logo {
            height: 120px;
            display: flex !important;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            filter: grayscale(100%);
            opacity: 0.7;
            transition: all 0.3s ease;
        }
        
        .partner-logo:hover {
            filter: grayscale(0%);
            opacity: 1;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.05) !important;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero-section {
                min-height: 600px;
            }
            
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .section-header {
                margin-bottom: 2rem !important;
            }
            
            .py-6, .py-7 {
                padding-top: 3rem;
                padding-bottom: 3rem;
            }
            
            .weather-data {
                display: block !important;
            }
            
            .weather-data span {
                display: block;
                margin-bottom: 0.5rem;
            }
        }
    </style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 639
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 640
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
    <script>
        \$(document).ready(function(){
            // Initialize slick slider for partners
            \$('.partners-slider').slick({
                dots: false,
                infinite: true,
                speed: 300,
                slidesToShow: 5,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,
                arrows: false,
                responsive: [
                    {
                        breakpoint: 1200,
                        settings: {
                            slidesToShow: 4
                        }
                    },
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 3
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 576,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });
            
            // Smooth scrolling for anchor links
            \$('a[href^=\"#\"]').on('click', function(event) {
                var target = \$(this.getAttribute('href'));
                if( target.length ) {
                    event.preventDefault();
                    \$('html, body').stop().animate({
                        scrollTop: target.offset().top - 80
                    }, 1000);
                }
            });
            
            // Weather API
            fetch('https://api.openweathermap.org/data/2.5/weather?q=Tunisia&units=metric&appid=VOTRE_CLE_API')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('weatherTemp').textContent = Math.round(data.main.temp) + '°C';
                    document.getElementById('weatherWind').textContent = Math.round(data.wind.speed * 3.6) + ' km/h';
                    document.getElementById('weatherHumidity').textContent = data.main.humidity + '%';
                    
                    const weatherIcon = document.querySelector('.weather-icon i');
                    if (data.weather[0].main === 'Rain') {
                        weatherIcon.className = 'fas fa-cloud-rain';
                    } else if (data.weather[0].main === 'Clouds') {
                        weatherIcon.className = 'fas fa-cloud';
                    } else if (data.weather[0].main === 'Clear') {
                        weatherIcon.className = 'fas fa-sun';
                    }
                });
        });
    </script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "home/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  934 => 640,  921 => 639,  593 => 322,  580 => 321,  563 => 314,  549 => 302,  539 => 298,  535 => 297,  532 => 296,  527 => 295,  524 => 293,  514 => 289,  510 => 288,  507 => 287,  503 => 286,  487 => 272,  478 => 268,  476 => 267,  469 => 264,  465 => 262,  457 => 258,  455 => 257,  450 => 254,  441 => 251,  438 => 250,  434 => 249,  429 => 247,  424 => 245,  419 => 243,  411 => 240,  405 => 239,  400 => 236,  395 => 235,  379 => 221,  370 => 217,  368 => 216,  359 => 212,  353 => 209,  349 => 208,  341 => 205,  336 => 202,  331 => 201,  248 => 121,  212 => 87,  203 => 83,  201 => 82,  188 => 74,  183 => 72,  171 => 65,  166 => 62,  161 => 61,  106 => 9,  102 => 7,  89 => 6,  66 => 4,  43 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("
{% extends 'base.html.twig' %}

{% block title %}Ramsar Tunisie - Protection des zones humides{% endblock %}

{% block body %}
    <!-- Hero Section -->
    <section class=\"hero-section position-relative overflow-hidden\">
        <div class=\"hero-background\" style=\"background-image: url('{{ asset('images/background.jpeg') }}')\"></div>
        <div class=\"container h-100\">
            <div class=\"row h-100 align-items-center\">
                <div class=\"hero-content text-white col-lg-8 mx-auto text-center\">
                    <h1 class=\"display-3 fw-bold mb-4 animate__animated animate__fadeInDown\">Explorez le patrimoine naturel tunisien</h1>
                    <p class=\"lead mb-5 fs-3 animate__animated animate__fadeIn animate__delay-1s\">Découvrez les zones humides remarquables de Sebkha Halk El Menzel et Oued El Sebou</p>
                    <div class=\"animate__animated animate__fadeInUp animate__delay-1s\">
                        <a href=\"#biodiversite\" class=\"btn btn-success btn-lg px-4 me-2 me-md-3 rounded-pill\">Découvrir</a>
                        <a href=\"#actions\" class=\"btn btn-outline-light btn-lg px-4 rounded-pill\">Nos actions</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Weather Alert -->
    <div class=\"weather-alert alert alert-info d-flex align-items-center mb-0\">
        <div class=\"container\">
            <div class=\"row align-items-center\">
                <div class=\"col-md-10\">
                    <div class=\"d-flex flex-wrap align-items-center\">
                        <div class=\"weather-icon me-3 fs-2 text-warning\">
                            <i class=\"fas fa-sun\"></i>
                        </div>
                        <div>
                            <h5 class=\"alert-heading mb-1 d-inline-block me-3\">Conditions météo actuelles</h5>
                            <div class=\"weather-data d-inline-block\">
                                <span class=\"me-3\"><i class=\"fas fa-temperature-high me-1\"></i> <span id=\"weatherTemp\">24°C</span></span>
                                <span class=\"me-3\"><i class=\"fas fa-wind me-1\"></i> <span id=\"weatherWind\">12 km/h</span></span>
                                <span><i class=\"fas fa-tint me-1\"></i> <span id=\"weatherHumidity\">65%</span></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class=\"col-md-2 text-md-end\">
                    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Biodiversity Section -->
    <section id=\"biodiversite\" class=\"py-7 bg-light-green\">
        <div class=\"container\">
            <div class=\"section-header text-center mb-6\">
                <span class=\"section-badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill mb-3 d-inline-block\">Nature</span>
                <h2 class=\"section-title display-4 fw-bold mb-3\">Biodiversité</h2>
                <p class=\"section-subtitle text-muted fs-5\">Découvrez la richesse écologique de nos sites Ramsar</p>
                <div class=\"divider mx-auto bg-success bg-opacity-25\"></div>
            </div>

            <div class=\"row g-4\">
                {% for cat in categories %}
                    <div class=\"col-md-6 col-lg-4\">
                        <div class=\"category-card card h-100 shadow-sm border-0 overflow-hidden transition-all\">
                            <div class=\"card-img-container ratio ratio-16x9\">
                                <img src=\"{{ asset('/images/' ~ cat.image) }}\" class=\"card-img-top\" alt=\"{{ cat.nom }}\" loading=\"lazy\">
                            </div>
                            <div class=\"card-body position-relative\">
                                <div class=\"d-flex align-items-center mb-3\">
                                    <div class=\"icon-box bg-success bg-opacity-10 text-success rounded-circle me-3\">
                                        <i class=\"fas fa-leaf\"></i>
                                    </div>
                                    <h3 class=\"h5 mb-0\">{{ cat.nom }}</h3>
                                </div>
                                <a href=\"{{ path('categorie_detail', {'slug': cat.slug}) }}\" class=\"stretched-link\"></a>
                                <div class=\"d-flex align-items-center text-success fw-bold\">
                                    Explorer
                                    <i class=\"fas fa-arrow-right ms-2\"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                {% else %}
                    <div class=\"col-12\">
                        <div class=\"alert alert-info text-center py-4\">Aucune catégorie disponible actuellement</div>
                    </div>
                {% endfor %}
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id=\"about\" class=\"py-7 bg-dark text-white position-relative\">
        <div class=\"bg-pattern\"></div>
        <div class=\"container position-relative\">
            <div class=\"row align-items-center\">
                <div class=\"col-lg-6 mb-5 mb-lg-0 pe-lg-5\">
                    <span class=\"section-badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill mb-3 d-inline-block\">Mission</span>
                    <h2 class=\"display-4 fw-bold mb-4\">Notre engagement pour la préservation</h2>
                    <div class=\"about-content fs-5\">
                        <p class=\"lead mb-4\">Dans le cadre du projet de développement du tourisme écologique pour la préservation de la biodiversité à Sebkha Halk El Menzel et Oued Essoud.</p>
                        <ul class=\"list-unstyled mb-4\">
                            <li class=\"mb-3 d-flex\">
                                <div class=\"icon-box-sm bg-success bg-opacity-10 text-success rounded-circle flex-shrink-0 me-3\">
                                    <i class=\"fas fa-check\"></i>
                                </div>
                                <span>Évaluer l'impact du tourisme sur ces sites naturels</span>
                            </li>
                            <li class=\"mb-3 d-flex\">
                                <div class=\"icon-box-sm bg-success bg-opacity-10 text-success rounded-circle flex-shrink-0 me-3\">
                                    <i class=\"fas fa-check\"></i>
                                </div>
                                <span>Déterminer leur capacité d'accueil</span>
                            </li>
                            <li class=\"d-flex\">
                                <div class=\"icon-box-sm bg-success bg-opacity-10 text-success rounded-circle flex-shrink-0 me-3\">
                                    <i class=\"fas fa-check\"></i>
                                </div>
                                <span>Promouvoir des activités respectueuses de l'environnement</span>
                            </li>
                        </ul>
                        <a href=\"{{ path('about') }}\" class=\"btn btn-outline-light rounded-pill px-4 mt-2\">En savoir plus</a>
                    </div>
                </div>
                <div class=\"col-lg-6\">
                    <div class=\"video-container rounded-3 overflow-hidden shadow-lg\">
                        <div class=\"ratio ratio-16x9\">
                            <iframe src=\"https://www.youtube.com/embed/cdUBMjCfMuA\" allowfullscreen class=\"rounded-3\"></iframe>
                        </div>
                        <div class=\"video-overlay d-flex align-items-center justify-content-center\">
                            <div class=\"play-button rounded-circle bg-success d-flex align-items-center justify-content-center\">
                                <i class=\"fas fa-play text-white\"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Eco Dashboard -->
    <section class=\"py-5 bg-light\">
        <div class=\"container\">
            <div class=\"eco-dashboard bg-white rounded-4 shadow-sm p-4 p-md-5\">
                <div class=\"row align-items-center mb-4\">
                    <div class=\"col-md-6\">
                        <h3 class=\"mb-0\"><i class=\"fas fa-chart-line text-success me-2\"></i>Indicateurs écologiques</h3>
                    </div>
                    <div class=\"col-md-6 text-md-end\">
                        <small class=\"text-muted\">Mis à jour: 15/06/2023</small>
                    </div>
                </div>
                
                <div class=\"row g-4\">
                    <div class=\"col-md-6\">
                        <div class=\"p-4 bg-light rounded-3 h-100\">
                            <h5 class=\"d-flex align-items-center mb-3\">
                                <i class=\"fas fa-tint text-info me-2\"></i> Qualité de l'eau
                            </h5>
                            <div class=\"progress mb-3\" style=\"height: 10px;\">
                                <div class=\"progress-bar bg-info\" role=\"progressbar\" style=\"width: 85%\"></div>
                            </div>
                            <div class=\"d-flex justify-content-between small text-muted\">
                                <span>Mauvaise</span>
                                <span>Excellente</span>
                            </div>
                        </div>
                    </div>
                    <div class=\"col-md-6\">
                        <div class=\"p-4 bg-light rounded-3 h-100\">
                            <h5 class=\"d-flex align-items-center mb-3\">
                                <i class=\"fas fa-biohazard text-success me-2\"></i> Biodiversité
                            </h5>
                            <div class=\"progress mb-3\" style=\"height: 10px;\">
                                <div class=\"progress-bar bg-success\" role=\"progressbar\" style=\"width: 72%\"></div>
                            </div>
                            <div class=\"d-flex justify-content-between small text-muted\">
                                <span>Faible</span>
                                <span>Élevée</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class=\"alert alert-warning mt-4 mb-0\">
                    <i class=\"fas fa-exclamation-triangle me-2\"></i> Niveau d'eau inférieur de 15% à la moyenne saisonnière
                </div>
            </div>
        </div>
    </section>
  <!-- Actions Section -->
    <section id=\"actions\" class=\"py-7 bg-white\">
        <div class=\"container\">
            <div class=\"section-header text-center mb-6\">
                <span class=\"section-badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill mb-3 d-inline-block\">Engagement</span>
                <h2 class=\"section-title display-4 fw-bold mb-3\">Nos actions de conservation</h2>
                <p class=\"section-subtitle text-muted fs-5\">Découvrez nos initiatives pour préserver l'environnement</p>
                <div class=\"divider mx-auto bg-success bg-opacity-25\"></div>
            </div>

            <div class=\"row g-4\">
                {% for action in actions %}
                    <div class=\"col-md-6 col-lg-3\">
                        <div class=\"action-card card h-100 border-0 shadow-sm transition-all\">
                            <div class=\"card-img-container\">
                                <img src=\"{{ asset('/images/' ~ action.image) }}\" class=\"card-img-top\" alt=\"{{ action.titre }}\">
                            </div>
                            <div class=\"card-body text-center px-3 py-4\">
                                <h3 class=\"h5 card-title fw-bold\">{{ action.titre }}</h3>
                                <p class=\"card-text text-muted small\">{{ action.description|u.truncate(100, '...') }}</p>
                            </div>
                            <div class=\"card-footer bg-transparent border-0 text-center pb-4 pt-0\">
                                <a href=\"{{ path('action_detail', {'slug': action.slug}) }}\" class=\"btn btn-outline-success btn-sm px-3\">Voir détails</a>
                            </div>
                        </div>
                    </div>
                {% else %}
                    <div class=\"col-12\">
                        <div class=\"alert alert-info text-center py-4\">Aucune action disponible actuellement</div>
                    </div>
                {% endfor %}
            </div>
        </div>
    </section>

    <section id=\"sentiers\" class=\"py-7 bg-light\">
        <div class=\"container\">
            <div class=\"section-header text-center mb-6\">
                <span class=\"section-badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill mb-3 d-inline-block\">Découverte</span>
                <h2 class=\"section-title display-4 fw-bold mb-3\">Sentiers écologiques</h2>
                <p class=\"section-subtitle text-muted fs-5\">Explorez nos parcours naturels guidés</p>
                <div class=\"divider mx-auto bg-success bg-opacity-25\"></div>
            </div>

            <div class=\"row g-4 justify-content-center\">
                {% for trail in trails %}
                    <div class=\"col-md-6 col-lg-4\">
                        <div class=\"trail-card card h-100 shadow-sm overflow-hidden transition-all\">
                            <div class=\"card-img-container ratio ratio-16x9\">
                                <img src=\"{{ asset('/images/' ~ trail.image) }}\" class=\"card-img-top\" alt=\"{{ trail.nom }}\" loading=\"lazy\">
                                <span class=\"badge position-absolute top-0 start-0 m-3 bg-{{ trail.difficulte|lower }}\">{{ trail.difficulte }}</span>
                            </div>
                            <div class=\"card-body\">
                                <h3 class=\"h5 card-title\">{{ trail.nom }}</h3>
                                <div class=\"trail-meta d-flex flex-wrap gap-2 mb-3\">
                                    <span class=\"badge bg-light text-dark\"><i class=\"far fa-clock me-1\"></i> {{ trail.duree }}</span>
                                </div>
                                <p class=\"card-text\">{{ trail.resume|raw }}</p>
                                <ul class=\"trail-points list-unstyled mb-4\">
                                    {% for point in trail.points|slice(0, 3) %}
                                        <li class=\"mb-2\">
                                            <i class=\"fas fa-map-marker-alt text-success me-2\"></i> {{ point.titre }}
                                        </li>
                                    {% endfor %}
                                </ul>
                            </div>
                            <div class=\"card-footer bg-transparent border-0 pt-0\">
                                {% if trail.slug %}
                                    <a href=\"{{ path('parcours_show', {'slug': trail.slug}) }}\" class=\"btn btn-success w-100 rounded-pill\">
                                        Découvrir ce sentier <i class=\"fas fa-arrow-right ms-2\"></i>
                                    </a>
                                {% else %}
                                    <button class=\"btn btn-secondary w-100 rounded-pill\" disabled>Page indisponible</button>
                                {% endif %}
                            </div>
                        </div>
                    </div>
                {% else %}
                    <div class=\"col-12\">
                        <div class=\"alert alert-info text-center py-4\">Aucun sentier disponible actuellement</div>
                    </div>
                {% endfor %}
            </div>
        </div>
    </section>
    <section id=\"partenaires\" class=\"py-7 bg-white\">
        <div class=\"container\">
            <div class=\"section-header text-center mb-6\">
                <span class=\"section-badge bg-warning bg-opacity-10 text-warning px-3 py-1 rounded-pill mb-3 d-inline-block\">Collaboration</span>
                <h2 class=\"section-title display-4 fw-bold mb-3\">Nos partenaires</h2>
                <p class=\"section-subtitle text-muted fs-5\">Ils nous soutiennent dans notre mission</p>
                <div class=\"divider mx-auto bg-warning bg-opacity-25\"></div>
            </div>
    <!-- Partners Section -->
    <div class=\"partners-carousel\">
        <div class=\"partners-track\">
            {% for partenaire in partenaires %}
                <div class=\"partner-item\">
                    <img src=\"{{ asset('/images/' ~ partenaire.logo) }}\" 
                        alt=\"{{ partenaire.nom }}\" 
                        loading=\"lazy\">
                </div>
            {% endfor %}

            {# duplication des logos pour un effet infini #}
            {% for partenaire in partenaires %}
                <div class=\"partner-item\">
                    <img src=\"{{ asset('/images/' ~ partenaire.logo) }}\" 
                        alt=\"{{ partenaire.nom }}\" 
                        loading=\"lazy\">
                </div>
            {% endfor %}
        </div>
    </div>
    </section>
    <!-- CTA Section -->
    <section class=\"py-6 bg-success text-white\">
        <div class=\"container\">
            <div class=\"row align-items-center\">
                <div class=\"col-lg-8 mb-4 mb-lg-0\">
                    <h2 class=\"h1 mb-3\">Prêt à nous rejoindre dans cette aventure écologique ?</h2>
                    <p class=\"lead mb-0 opacity-75\">Ensemble, protégeons les zones humides de Tunisie pour les générations futures.</p>
                </div>
                <div class=\"col-lg-4 text-lg-end\">
                    <a href=\"{{ path('contact') }}\" class=\"btn btn-light btn-lg px-4 rounded-pill me-3\">Nous contacter</a>
                </div>
            </div>
        </div>
    </section>
{% endblock %}

{% block stylesheets %}
    {{ parent() }}
    <style>
        :root {
            --bs-success-rgb: 25, 135, 84;
            --bs-warning-rgb: 255, 193, 7;
            --bs-light-green: #f8fbf8;
        }
        
        /* Global Styles */
        body {
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
        }
        
        .py-6 {
            padding-top: 5rem;
            padding-bottom: 5rem;
        }
        
        .py-7 {
            padding-top: 6rem;
            padding-bottom: 6rem;
        }
        
        .bg-light-green {
            background-color: var(--bs-light-green);
        }
        
        /* Section Headers */
        .section-header {
            position: relative;
            margin-bottom: 3rem;
        }
        
        .section-badge {
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        
        .section-title {
            position: relative;
        }
        
        .section-subtitle {
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .divider {
            width: 80px;
            height: 3px;
            opacity: 0.5;
        }
        
        /* Hero Section */
        .hero-section {
            height: 90vh;
            min-height: 650px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            z-index: 0;
        }
        
        .hero-background::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.3) 100%);
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero-content h1 {
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        
        /* Weather Alert */
        .weather-alert {
            border-radius: 0;
            border: none;
            padding: 1rem;
        }
        
        .weather-icon {
            min-width: 40px;
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .card-img-container {
            overflow: hidden;
        }
        
        .ratio-16x9 {
            aspect-ratio: 16 / 9;
        }
        
        .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .category-card:hover .card-img-top,
        .action-card:hover .card-img-top,
        .trail-card:hover .card-img-top {
            transform: scale(1.05);
        }
        
        .transition-all {
            transition: all 0.3s ease;
        }
        
        .category-card:hover,
        .action-card:hover,
        .trail-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 1rem 3rem rgba(0,0,0,0.1) !important;
        }
        
        /* Icon boxes */
        .icon-box {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .icon-box-sm {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
        }
        
        /* Badges */
        .bg-facile { background-color: #28a745 !important; }
        .bg-moyen { background-color: #ffc107 !important; color: #000 !important; }
        .bg-difficile { background-color: #dc3545 !important; }
        
        /* About section */
        .bg-dark {
            background-color: #1a1a1a !important;
        }
        
        .bg-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.03;
            background-image: url(\"data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.4'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E\");
        }
        
        /* Video container */
        .video-container {
            position: relative;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 1rem 3rem rgba(0,0,0,0.2);
        }
        
        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.2);
            z-index: 1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .video-container:hover .video-overlay {
            opacity: 1;
        }
        
        .play-button {
            width: 70px;
            height: 70px;
            background: var(--bs-success);
            transition: all 0.3s ease;
        }
        
        .video-container:hover .play-button {
            transform: scale(1.1);
        }
        
        /* Eco Dashboard */
        .eco-dashboard {
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        /* Partners slider */
.partners-carousel {
    overflow: hidden;
    white-space: nowrap;
    background: #fff;
    padding: 20px 0;
}

.partners-track {
    display: flex;
    animation: scroll 20s linear infinite;
}

.partner-item {
    flex: 0 0 auto;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 0 30px;
}

.partner-item img {
    max-height: 80px;
    width: auto;
    display: block;
    filter: grayscale(100%);
    transition: filter 0.3s ease;
}

.partner-item img:hover {
    filter: grayscale(0%);
}

@keyframes scroll {
    from {
        transform: translateX(0);
    }
    to {
        transform: translateX(-50%);
    }
}


        
        .partner-logo {
            height: 120px;
            display: flex !important;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            filter: grayscale(100%);
            opacity: 0.7;
            transition: all 0.3s ease;
        }
        
        .partner-logo:hover {
            filter: grayscale(0%);
            opacity: 1;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.05) !important;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero-section {
                min-height: 600px;
            }
            
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .section-header {
                margin-bottom: 2rem !important;
            }
            
            .py-6, .py-7 {
                padding-top: 3rem;
                padding-bottom: 3rem;
            }
            
            .weather-data {
                display: block !important;
            }
            
            .weather-data span {
                display: block;
                margin-bottom: 0.5rem;
            }
        }
    </style>
{% endblock %}

{% block javascripts %}
    {{ parent() }}
    <script>
        \$(document).ready(function(){
            // Initialize slick slider for partners
            \$('.partners-slider').slick({
                dots: false,
                infinite: true,
                speed: 300,
                slidesToShow: 5,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,
                arrows: false,
                responsive: [
                    {
                        breakpoint: 1200,
                        settings: {
                            slidesToShow: 4
                        }
                    },
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 3
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 576,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });
            
            // Smooth scrolling for anchor links
            \$('a[href^=\"#\"]').on('click', function(event) {
                var target = \$(this.getAttribute('href'));
                if( target.length ) {
                    event.preventDefault();
                    \$('html, body').stop().animate({
                        scrollTop: target.offset().top - 80
                    }, 1000);
                }
            });
            
            // Weather API
            fetch('https://api.openweathermap.org/data/2.5/weather?q=Tunisia&units=metric&appid=VOTRE_CLE_API')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('weatherTemp').textContent = Math.round(data.main.temp) + '°C';
                    document.getElementById('weatherWind').textContent = Math.round(data.wind.speed * 3.6) + ' km/h';
                    document.getElementById('weatherHumidity').textContent = data.main.humidity + '%';
                    
                    const weatherIcon = document.querySelector('.weather-icon i');
                    if (data.weather[0].main === 'Rain') {
                        weatherIcon.className = 'fas fa-cloud-rain';
                    } else if (data.weather[0].main === 'Clouds') {
                        weatherIcon.className = 'fas fa-cloud';
                    } else if (data.weather[0].main === 'Clear') {
                        weatherIcon.className = 'fas fa-sun';
                    }
                });
        });
    </script>
{% endblock %}", "home/index.html.twig", "/home/salma/ramsar-symfony/templates/home/index.html.twig");
    }
}
