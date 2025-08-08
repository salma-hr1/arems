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

/* parcours/index.html.twig */
class __TwigTemplate_da73347b75fbefd9be1c6c3e8ca25fac extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "parcours/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "parcours/index.html.twig"));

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

        yield "Ramsar Tunisie - ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["trail"]) || array_key_exists("trail", $context) ? $context["trail"] : (function () { throw new RuntimeError('Variable "trail" does not exist.', 4, $this->source); })()), "nom", [], "any", false, false, false, 4), "html", null, true);
        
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
        yield "    <!-- Hero Section pour le sentier -->
    <section class=\"hero-section position-relative overflow-hidden\">
        <div class=\"hero-background\" style=\"background-image: url('";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("images/" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["trail"]) || array_key_exists("trail", $context) ? $context["trail"] : (function () { throw new RuntimeError('Variable "trail" does not exist.', 9, $this->source); })()), "image", [], "any", false, false, false, 9))), "html", null, true);
        yield "')\"></div>
        <div class=\"hero-content text-center text-white\">
            <h1 class=\"display-4 fw-bold mb-4\">";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["trail"]) || array_key_exists("trail", $context) ? $context["trail"] : (function () { throw new RuntimeError('Variable "trail" does not exist.', 11, $this->source); })()), "nom", [], "any", false, false, false, 11), "html", null, true);
        yield "</h1>
            <div class=\"trail-meta\">
                <span class=\"badge bg-";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::lower($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["trail"]) || array_key_exists("trail", $context) ? $context["trail"] : (function () { throw new RuntimeError('Variable "trail" does not exist.', 13, $this->source); })()), "difficulte", [], "any", false, false, false, 13)), "html", null, true);
        yield " me-2\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["trail"]) || array_key_exists("trail", $context) ? $context["trail"] : (function () { throw new RuntimeError('Variable "trail" does not exist.', 13, $this->source); })()), "difficulte", [], "any", false, false, false, 13), "html", null, true);
        yield "</span>
                <span class=\"badge bg-secondary\"><i class=\"far fa-clock me-1\"></i> ";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["trail"]) || array_key_exists("trail", $context) ? $context["trail"] : (function () { throw new RuntimeError('Variable "trail" does not exist.', 14, $this->source); })()), "duree", [], "any", false, false, false, 14), "html", null, true);
        yield "</span>
            </div>
        </div>
    </section>

    <!-- Contenu principal du sentier -->
    <section class=\"py-5\">
        <div class=\"container\">
            <div class=\"row\">
                <div class=\"col-lg-8 mx-auto\">
                    <div class=\"trail-content mb-5\">
                        <h2 class=\"text-success mb-4\">Description du sentier</h2>
                        <div class=\"lead mb-4\">";
        // line 26
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["trail"]) || array_key_exists("trail", $context) ? $context["trail"] : (function () { throw new RuntimeError('Variable "trail" does not exist.', 26, $this->source); })()), "resume", [], "any", false, false, false, 26);
        yield "</div>
                        
                        <div class=\"trail-map mb-5\">
                            <h3 class=\"text-success mb-3\">Carte du parcours</h3>
                            <div class=\"ratio ratio-16x9 bg-light rounded\">
                                ";
        // line 32
        yield "                                <div class=\"d-flex justify-content-center align-items-center h-100\">
                                    <img src=\"";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/map-placeholder.png"), "html", null, true);
        yield "\" alt=\"Carte du sentier\" class=\"img-fluid\">
                                </div>
                            </div>
                        </div>

                        <div class=\"trail-points mb-5\">
                            <h3 class=\"text-success mb-3\">Points d'intérêt</h3>
                            <div class=\"accordion\" id=\"pointsAccordion\">
                                ";
        // line 41
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["trail"]) || array_key_exists("trail", $context) ? $context["trail"] : (function () { throw new RuntimeError('Variable "trail" does not exist.', 41, $this->source); })()), "points", [], "any", false, false, false, 41));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["point"]) {
            // line 42
            yield "                                    <div class=\"accordion-item\">
                                        <h2 class=\"accordion-header\" id=\"heading";
            // line 43
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 43), "html", null, true);
            yield "\">
                                            <button class=\"accordion-button ";
            // line 44
            if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "collapsed";
            }
            yield "\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#collapse";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 44), "html", null, true);
            yield "\" aria-expanded=\"";
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
            yield "\" aria-controls=\"collapse";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 44), "html", null, true);
            yield "\">
                                                Point #";
            // line 45
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 45), "html", null, true);
            yield ": ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString($context["point"]), "truncate", [50, "..."], "method", false, false, false, 45), "html", null, true);
            yield "
                                            </button>
                                        </h2>
                                        <div id=\"collapse";
            // line 48
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 48), "html", null, true);
            yield "\" class=\"accordion-collapse collapse ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 48)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "show";
            }
            yield "\" aria-labelledby=\"heading";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 48), "html", null, true);
            yield "\" data-bs-parent=\"#pointsAccordion\">
                                            <div class=\"accordion-body\">
                                                <p>";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["point"], "html", null, true);
            yield "</p>
                                                ";
            // line 51
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 51) == 1)) {
                // line 52
                yield "                                                    <img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/cap2.png"), "html", null, true);
                yield "\" alt=\"Point de départ\" class=\"img-fluid rounded mb-3\">
                                                ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 53
$context["loop"], "index", [], "any", false, false, false, 53) == 2)) {
                // line 54
                yield "                                                    <img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/cap3.png"), "html", null, true);
                yield "\" alt=\"Zone de reboisement\" class=\"img-fluid rounded mb-3\">
                                                ";
            }
            // line 56
            yield "                                            </div>
                                        </div>
                                    </div>
                                ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['point'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 60
        yield "                            </div>
                        </div>

                        <div class=\"trail-gallery mb-5\">
                            <h3 class=\"text-success mb-3\">Galerie photo</h3>
                            <div class=\"row g-3\">
                                <div class=\"col-md-4\">
                                    <a href=\"";
        // line 67
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/cap4.png"), "html", null, true);
        yield "\" data-lightbox=\"trail-gallery\">
                                        <img src=\"";
        // line 68
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/cap4.png"), "html", null, true);
        yield "\" alt=\"Sentier\" class=\"img-fluid rounded\">
                                    </a>
                                </div>
                                <div class=\"col-md-4\">
                                    <a href=\"";
        // line 72
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/cap5.png"), "html", null, true);
        yield "\" data-lightbox=\"trail-gallery\">
                                        <img src=\"";
        // line 73
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/cap5.png"), "html", null, true);
        yield "\" alt=\"Faune\" class=\"img-fluid rounded\">
                                    </a>
                                </div>
                                <div class=\"col-md-4\">
                                    <a href=\"";
        // line 77
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/cap6.png"), "html", null, true);
        yield "\" data-lightbox=\"trail-gallery\">
                                        <img src=\"";
        // line 78
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/cap6.png"), "html", null, true);
        yield "\" alt=\"Flore\" class=\"img-fluid rounded\">
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class=\"trail-tips bg-light p-4 rounded mb-5\">
                            <h3 class=\"text-success mb-3\">Conseils pratiques</h3>
                            <ul class=\"list-unstyled\">
                                <li class=\"mb-2\"><i class=\"fas fa-check-circle text-success me-2\"></i> Prévoir des chaussures de marche confortables</li>
                                <li class=\"mb-2\"><i class=\"fas fa-check-circle text-success me-2\"></i> Apporter de l'eau et une protection solaire</li>
                                <li class=\"mb-2\"><i class=\"fas fa-check-circle text-success me-2\"></i> Respecter la faune et la flore</li>
                                <li class=\"mb-2\"><i class=\"fas fa-check-circle text-success me-2\"></i> Ne pas quitter les sentiers balisés</li>
                            </ul>
                        </div>
                    </div>

                    <div class=\"text-center\">
                        <a href=\"";
        // line 96
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("trails");
        yield "\" class=\"btn btn-outline-success me-2\">
                            <i class=\"fas fa-arrow-left me-1\"></i> Retour aux sentiers
                        </a>
                        <a href=\"#\" class=\"btn btn-success\" data-bs-toggle=\"modal\" data-bs-target=\"#reservationModal\">
                            <i class=\"fas fa-calendar-check me-1\"></i> Réserver une visite
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal de réservation -->
    <div class=\"modal fade\" id=\"reservationModal\" tabindex=\"-1\" aria-labelledby=\"reservationModalLabel\" aria-hidden=\"true\">
        <div class=\"modal-dialog\">
            <div class=\"modal-content\">
                <div class=\"modal-header bg-success text-white\">
                    <h5 class=\"modal-title\" id=\"reservationModalLabel\">Réserver une visite guidée</h5>
                    <button type=\"button\" class=\"btn-close btn-close-white\" data-bs-dismiss=\"modal\" aria-label=\"Close\"></button>
                </div>
                <div class=\"modal-body\">
                    <form id=\"reservationForm\">
                        <div class=\"mb-3\">
                            <label for=\"reservationName\" class=\"form-label\">Nom complet</label>
                            <input type=\"text\" class=\"form-control\" id=\"reservationName\" required>
                        </div>
                        <div class=\"mb-3\">
                            <label for=\"reservationEmail\" class=\"form-label\">Email</label>
                            <input type=\"email\" class=\"form-control\" id=\"reservationEmail\" required>
                        </div>
                        <div class=\"mb-3\">
                            <label for=\"reservationDate\" class=\"form-label\">Date souhaitée</label>
                            <input type=\"date\" class=\"form-control\" id=\"reservationDate\" required>
                        </div>
                        <div class=\"mb-3\">
                            <label for=\"reservationParticipants\" class=\"form-label\">Nombre de participants</label>
                            <input type=\"number\" class=\"form-control\" id=\"reservationParticipants\" min=\"1\" max=\"20\" required>
                        </div>
                    </form>
                </div>
                <div class=\"modal-footer\">
                    <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Annuler</button>
                    <button type=\"button\" class=\"btn btn-success\" id=\"submitReservation\">Confirmer</button>
                </div>
            </div>
        </div>
    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 145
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

        // line 146
        yield "    ";
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
    <style>
        .hero-section {
            height: 60vh;
            position: relative;
        }
        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            z-index: 0;
        }
        .hero-background::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .hero-content {
            position: relative;
            z-index: 1;
            padding-top: 20vh;
        }
        .trail-meta {
            font-size: 1.2rem;
        }
        .bg-facile { background-color: #28a745 !important; }
        .bg-moyen { background-color: #ffc107 !important; color: #000 !important; }
        .bg-difficile { background-color: #dc3545 !important; }
        .trail-content img {
            max-width: 100%;
            height: auto;
            margin: 1rem 0;
            border-radius: 0.5rem;
        }
    </style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 191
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

        // line 192
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
    <script>
        // Script pour la réservation
        document.getElementById('submitReservation').addEventListener('click', function() {
            const form = document.getElementById('reservationForm');
            if (form.checkValidity()) {
                // Ici vous pourriez ajouter une requête AJAX pour envoyer la réservation
                alert('Votre demande de réservation a bien été enregistrée. Nous vous contacterons pour confirmation.');
                var modal = bootstrap.Modal.getInstance(document.getElementById('reservationModal'));
                modal.hide();
            } else {
                form.reportValidity();
            }
        });

        // Initialisation de lightbox si vous utilisez ce plugin
        if (typeof lightbox !== 'undefined') {
            lightbox.option({
                'resizeDuration': 200,
                'wrapAround': true
            });
        }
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
        return "parcours/index.html.twig";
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
        return array (  448 => 192,  435 => 191,  379 => 146,  366 => 145,  307 => 96,  286 => 78,  282 => 77,  275 => 73,  271 => 72,  264 => 68,  260 => 67,  251 => 60,  234 => 56,  228 => 54,  226 => 53,  221 => 52,  219 => 51,  215 => 50,  204 => 48,  196 => 45,  184 => 44,  180 => 43,  177 => 42,  160 => 41,  149 => 33,  146 => 32,  138 => 26,  123 => 14,  117 => 13,  112 => 11,  107 => 9,  103 => 7,  90 => 6,  66 => 4,  43 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/trail/show.html.twig #}
{% extends 'base.html.twig' %}

{% block title %}Ramsar Tunisie - {{ trail.nom }}{% endblock %}

{% block body %}
    <!-- Hero Section pour le sentier -->
    <section class=\"hero-section position-relative overflow-hidden\">
        <div class=\"hero-background\" style=\"background-image: url('{{ asset('images/' ~ trail.image) }}')\"></div>
        <div class=\"hero-content text-center text-white\">
            <h1 class=\"display-4 fw-bold mb-4\">{{ trail.nom }}</h1>
            <div class=\"trail-meta\">
                <span class=\"badge bg-{{ trail.difficulte|lower }} me-2\">{{ trail.difficulte }}</span>
                <span class=\"badge bg-secondary\"><i class=\"far fa-clock me-1\"></i> {{ trail.duree }}</span>
            </div>
        </div>
    </section>

    <!-- Contenu principal du sentier -->
    <section class=\"py-5\">
        <div class=\"container\">
            <div class=\"row\">
                <div class=\"col-lg-8 mx-auto\">
                    <div class=\"trail-content mb-5\">
                        <h2 class=\"text-success mb-4\">Description du sentier</h2>
                        <div class=\"lead mb-4\">{{ trail.resume|raw }}</div>
                        
                        <div class=\"trail-map mb-5\">
                            <h3 class=\"text-success mb-3\">Carte du parcours</h3>
                            <div class=\"ratio ratio-16x9 bg-light rounded\">
                                {# Ici vous pourriez intégrer une carte dynamique avec les points #}
                                <div class=\"d-flex justify-content-center align-items-center h-100\">
                                    <img src=\"{{ asset('images/map-placeholder.png') }}\" alt=\"Carte du sentier\" class=\"img-fluid\">
                                </div>
                            </div>
                        </div>

                        <div class=\"trail-points mb-5\">
                            <h3 class=\"text-success mb-3\">Points d'intérêt</h3>
                            <div class=\"accordion\" id=\"pointsAccordion\">
                                {% for point in trail.points %}
                                    <div class=\"accordion-item\">
                                        <h2 class=\"accordion-header\" id=\"heading{{ loop.index }}\">
                                            <button class=\"accordion-button {% if not loop.first %}collapsed{% endif %}\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#collapse{{ loop.index }}\" aria-expanded=\"{{ loop.first ? 'true' : 'false' }}\" aria-controls=\"collapse{{ loop.index }}\">
                                                Point #{{ loop.index }}: {{ point|u.truncate(50, '...') }}
                                            </button>
                                        </h2>
                                        <div id=\"collapse{{ loop.index }}\" class=\"accordion-collapse collapse {% if loop.first %}show{% endif %}\" aria-labelledby=\"heading{{ loop.index }}\" data-bs-parent=\"#pointsAccordion\">
                                            <div class=\"accordion-body\">
                                                <p>{{ point }}</p>
                                                {% if loop.index == 1 %}
                                                    <img src=\"{{ asset('images/cap2.png') }}\" alt=\"Point de départ\" class=\"img-fluid rounded mb-3\">
                                                {% elseif loop.index == 2 %}
                                                    <img src=\"{{ asset('images/cap3.png') }}\" alt=\"Zone de reboisement\" class=\"img-fluid rounded mb-3\">
                                                {% endif %}
                                            </div>
                                        </div>
                                    </div>
                                {% endfor %}
                            </div>
                        </div>

                        <div class=\"trail-gallery mb-5\">
                            <h3 class=\"text-success mb-3\">Galerie photo</h3>
                            <div class=\"row g-3\">
                                <div class=\"col-md-4\">
                                    <a href=\"{{ asset('images/cap4.png') }}\" data-lightbox=\"trail-gallery\">
                                        <img src=\"{{ asset('images/cap4.png') }}\" alt=\"Sentier\" class=\"img-fluid rounded\">
                                    </a>
                                </div>
                                <div class=\"col-md-4\">
                                    <a href=\"{{ asset('images/cap5.png') }}\" data-lightbox=\"trail-gallery\">
                                        <img src=\"{{ asset('images/cap5.png') }}\" alt=\"Faune\" class=\"img-fluid rounded\">
                                    </a>
                                </div>
                                <div class=\"col-md-4\">
                                    <a href=\"{{ asset('images/cap6.png') }}\" data-lightbox=\"trail-gallery\">
                                        <img src=\"{{ asset('images/cap6.png') }}\" alt=\"Flore\" class=\"img-fluid rounded\">
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class=\"trail-tips bg-light p-4 rounded mb-5\">
                            <h3 class=\"text-success mb-3\">Conseils pratiques</h3>
                            <ul class=\"list-unstyled\">
                                <li class=\"mb-2\"><i class=\"fas fa-check-circle text-success me-2\"></i> Prévoir des chaussures de marche confortables</li>
                                <li class=\"mb-2\"><i class=\"fas fa-check-circle text-success me-2\"></i> Apporter de l'eau et une protection solaire</li>
                                <li class=\"mb-2\"><i class=\"fas fa-check-circle text-success me-2\"></i> Respecter la faune et la flore</li>
                                <li class=\"mb-2\"><i class=\"fas fa-check-circle text-success me-2\"></i> Ne pas quitter les sentiers balisés</li>
                            </ul>
                        </div>
                    </div>

                    <div class=\"text-center\">
                        <a href=\"{{ path('trails') }}\" class=\"btn btn-outline-success me-2\">
                            <i class=\"fas fa-arrow-left me-1\"></i> Retour aux sentiers
                        </a>
                        <a href=\"#\" class=\"btn btn-success\" data-bs-toggle=\"modal\" data-bs-target=\"#reservationModal\">
                            <i class=\"fas fa-calendar-check me-1\"></i> Réserver une visite
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal de réservation -->
    <div class=\"modal fade\" id=\"reservationModal\" tabindex=\"-1\" aria-labelledby=\"reservationModalLabel\" aria-hidden=\"true\">
        <div class=\"modal-dialog\">
            <div class=\"modal-content\">
                <div class=\"modal-header bg-success text-white\">
                    <h5 class=\"modal-title\" id=\"reservationModalLabel\">Réserver une visite guidée</h5>
                    <button type=\"button\" class=\"btn-close btn-close-white\" data-bs-dismiss=\"modal\" aria-label=\"Close\"></button>
                </div>
                <div class=\"modal-body\">
                    <form id=\"reservationForm\">
                        <div class=\"mb-3\">
                            <label for=\"reservationName\" class=\"form-label\">Nom complet</label>
                            <input type=\"text\" class=\"form-control\" id=\"reservationName\" required>
                        </div>
                        <div class=\"mb-3\">
                            <label for=\"reservationEmail\" class=\"form-label\">Email</label>
                            <input type=\"email\" class=\"form-control\" id=\"reservationEmail\" required>
                        </div>
                        <div class=\"mb-3\">
                            <label for=\"reservationDate\" class=\"form-label\">Date souhaitée</label>
                            <input type=\"date\" class=\"form-control\" id=\"reservationDate\" required>
                        </div>
                        <div class=\"mb-3\">
                            <label for=\"reservationParticipants\" class=\"form-label\">Nombre de participants</label>
                            <input type=\"number\" class=\"form-control\" id=\"reservationParticipants\" min=\"1\" max=\"20\" required>
                        </div>
                    </form>
                </div>
                <div class=\"modal-footer\">
                    <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Annuler</button>
                    <button type=\"button\" class=\"btn btn-success\" id=\"submitReservation\">Confirmer</button>
                </div>
            </div>
        </div>
    </div>
{% endblock %}

{% block stylesheets %}
    {{ parent() }}
    <style>
        .hero-section {
            height: 60vh;
            position: relative;
        }
        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            z-index: 0;
        }
        .hero-background::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .hero-content {
            position: relative;
            z-index: 1;
            padding-top: 20vh;
        }
        .trail-meta {
            font-size: 1.2rem;
        }
        .bg-facile { background-color: #28a745 !important; }
        .bg-moyen { background-color: #ffc107 !important; color: #000 !important; }
        .bg-difficile { background-color: #dc3545 !important; }
        .trail-content img {
            max-width: 100%;
            height: auto;
            margin: 1rem 0;
            border-radius: 0.5rem;
        }
    </style>
{% endblock %}

{% block javascripts %}
    {{ parent() }}
    <script>
        // Script pour la réservation
        document.getElementById('submitReservation').addEventListener('click', function() {
            const form = document.getElementById('reservationForm');
            if (form.checkValidity()) {
                // Ici vous pourriez ajouter une requête AJAX pour envoyer la réservation
                alert('Votre demande de réservation a bien été enregistrée. Nous vous contacterons pour confirmation.');
                var modal = bootstrap.Modal.getInstance(document.getElementById('reservationModal'));
                modal.hide();
            } else {
                form.reportValidity();
            }
        });

        // Initialisation de lightbox si vous utilisez ce plugin
        if (typeof lightbox !== 'undefined') {
            lightbox.option({
                'resizeDuration': 200,
                'wrapAround': true
            });
        }
    </script>
{% endblock %}", "parcours/index.html.twig", "/home/salma/ramsar-symfony/templates/parcours/index.html.twig");
    }
}
