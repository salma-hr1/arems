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

/* categorie/show.html.twig */
class __TwigTemplate_5a3c0144eea97fcb233815d94f825bbf extends Template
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
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "categorie/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "categorie/show.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        yield "Liste des espèces - ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["categorie"]) || array_key_exists("categorie", $context) ? $context["categorie"] : (function () { throw new RuntimeError('Variable "categorie" does not exist.', 3, $this->source); })()), "nom", [], "any", false, false, false, 3), "html", null, true);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "<div class=\"container py-5\">
    <!-- En-tête amélioré -->
    <div class=\"text-center mb-5\">
        <div class=\"d-flex justify-content-center align-items-center mb-3\">
            <i class=\"fas fa-leaf fa-3x text-success me-3\"></i>
            <h1 class=\"display-4 fw-bold text-success mb-0\">";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["categorie"]) || array_key_exists("categorie", $context) ? $context["categorie"] : (function () { throw new RuntimeError('Variable "categorie" does not exist.', 11, $this->source); })()), "nom", [], "any", false, false, false, 11), "html", null, true);
        yield "</h1>
        </div>
        <div class=\"d-flex justify-content-center align-items-center\">
            <span class=\"badge bg-success bg-opacity-10 text-success fs-5 px-3 py-2\">
                <i class=\"fas fa-paw me-2\"></i> ";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["especes"]) || array_key_exists("especes", $context) ? $context["especes"] : (function () { throw new RuntimeError('Variable "especes" does not exist.', 15, $this->source); })())), "html", null, true);
        yield " espèces
            </span>
        </div>
        <div class=\"divider bg-success mx-auto mt-3\" style=\"width: 80px; height: 3px;\"></div>
    </div>

    <!-- Barre de recherche -->
    <div class=\"row mb-4\">
        <div class=\"col-md-6 mx-auto\">
            <div class=\"input-group shadow-sm rounded-pill\">
                <span class=\"input-group-text bg-success text-white border-0\">
                    <i class=\"fas fa-search\"></i>
                </span>
                <input type=\"text\" id=\"searchInput\" class=\"form-control border-0 rounded-pill\" placeholder=\"Rechercher une espèce...\">
            </div>
        </div>
    </div>

    <!-- Liste des espèces -->
    ";
        // line 34
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["especes"]) || array_key_exists("especes", $context) ? $context["especes"] : (function () { throw new RuntimeError('Variable "especes" does not exist.', 34, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 35
            yield "        <div class=\"row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4\">
            ";
            // line 36
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["especes"]) || array_key_exists("especes", $context) ? $context["especes"] : (function () { throw new RuntimeError('Variable "especes" does not exist.', 36, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["espece"]) {
                // line 37
                yield "                <div class=\"col mb-4\">
                    <div class=\"card h-100 border-0 shadow-sm transition-all position-relative\">
                        <a href=\"";
                // line 39
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("espece_detail", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["espece"], "slug", [], "any", false, false, false, 39)]), "html", null, true);
                yield "\" class=\"text-decoration-none text-dark stretched-link\">
                            <div class=\"card-img-container ratio ratio-16x9 overflow-hidden\">
                                ";
                // line 41
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["espece"], "image", [], "any", false, false, false, 41)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 42
                    yield "                                    <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("images/" . CoreExtension::getAttribute($this->env, $this->source, $context["espece"], "image", [], "any", false, false, false, 42))), "html", null, true);
                    yield "\" 
                                         class=\"card-img-top object-fit-cover\" 
                                         alt=\"";
                    // line 44
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["espece"], "nom", [], "any", false, false, false, 44), "html", null, true);
                    yield "\"
                                         loading=\"lazy\">
                                ";
                } else {
                    // line 47
                    yield "                                    <div class=\"bg-light d-flex align-items-center justify-content-center h-100\">
                                        <i class=\"fas fa-image fa-4x text-muted opacity-25\"></i>
                                    </div>
                                ";
                }
                // line 51
                yield "                            </div>
                        </a>
                        
                        <div class=\"card-body position-relative\">
                            <div class=\"z-index-1\">
                                <h5 class=\"card-title fw-bold text-center\">";
                // line 56
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["espece"], "nom", [], "any", false, false, false, 56), "html", null, true);
                yield "</h5>
                                ";
                // line 57
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["espece"], "description", [], "any", false, false, false, 57)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 58
                    yield "                                    <p class=\"card-text text-muted\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(CoreExtension::getAttribute($this->env, $this->source, $context["espece"], "description", [], "any", false, false, false, 58)), "truncate", [100, "..."], "method", false, false, false, 58), "html", null, true);
                    yield "</p>
                                ";
                }
                // line 60
                yield "                            </div>
                            
                            ";
                // line 62
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["espece"], "son", [], "any", false, false, false, 62)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 63
                    yield "                                <div class=\"audio-player mt-3\">
                                    <audio controls class=\"w-100 rounded-pill\" style=\"height: 40px;\">
                                        <source src=\"";
                    // line 65
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("sons/" . CoreExtension::getAttribute($this->env, $this->source, $context["espece"], "son", [], "any", false, false, false, 65))), "html", null, true);
                    yield "\" type=\"audio/mpeg\">
                                    </audio>
                                </div>
                            ";
                }
                // line 69
                yield "                        </div>
                        
                        <div class=\"card-footer bg-transparent border-top-0 text-center pt-0\">
                            <a href=\"";
                // line 72
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("espece_detail", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["espece"], "slug", [], "any", false, false, false, 72)]), "html", null, true);
                yield "\" 
                               class=\"btn btn-sm btn-outline-success px-3\">
                                <i class=\"fas fa-eye me-1\"></i> Voir détails
                            </a>
                        </div>
                    </div>
                </div>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['espece'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 80
            yield "        </div>
    ";
        } else {
            // line 82
            yield "        <div class=\"text-center py-5 my-5\">
            <i class=\"fas fa-binoculars fa-4x text-muted mb-4 opacity-25\"></i>
            <h3 class=\"text-muted\">Aucune espèce disponible</h3>
            <p class=\"text-muted mb-4\">Il n'y a pas encore d'espèces dans cette catégorie.</p>
            <a href=\"";
            // line 86
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home");
            yield "\" class=\"btn btn-success px-4\">
                <i class=\"fas fa-home me-2\"></i> Retour à l'accueil
            </a>
        </div>
    ";
        }
        // line 91
        yield "</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 94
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

        // line 95
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
<style>
    /* Styles spécifiques */
    .card {
        border-radius: 0.75rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    
    .card-img-container {
        position: relative;
    }
    
    .object-fit-cover {
        object-fit: cover;
        width: 100%;
        height: 100%;
        transition: transform 0.5s ease;
    }
    
    .card:hover .object-fit-cover {
        transform: scale(1.05);
    }
    
    .transition-all {
        transition: all 0.3s ease;
    }
    
    .divider {
        opacity: 0.5;
    }
    
    .audio-player audio {
        width: 100%;
    }
    
    .audio-player audio::-webkit-media-controls-panel {
        background-color: #f8f9fa;
    }
    
    .audio-player audio::-webkit-media-controls-play-button,
    .audio-player audio::-webkit-media-controls-mute-button {
        background-color: #198754;
        border-radius: 50%;
    }
    
    /* Style pour la recherche */
    #searchInput {
        padding: 0.75rem 1rem;
    }
    
    /* Style pour le message vide */
    .empty-state {
        opacity: 0.7;
    }
    
    .z-index-1 {
        z-index: 1;
    }
</style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 162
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

        // line 163
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
<script>
    // Fonctionnalité de recherche
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const speciesCards = document.querySelectorAll('.col.mb-4');
        
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                
                speciesCards.forEach(card => {
                    const title = card.querySelector('.card-title').textContent.toLowerCase();
                    const description = card.querySelector('.card-text')?.textContent.toLowerCase() || '';
                    
                    if (title.includes(searchTerm) || description.includes(searchTerm)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }
        
        // Gestion des lecteurs audio (un seul à la fois)
        document.querySelectorAll('audio').forEach(audio => {
            audio.addEventListener('play', function() {
                document.querySelectorAll('audio').forEach(otherAudio => {
                    if (otherAudio !== audio && !otherAudio.paused) {
                        otherAudio.pause();
                    }
                });
            });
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
        return "categorie/show.html.twig";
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
        return array (  365 => 163,  352 => 162,  275 => 95,  262 => 94,  250 => 91,  242 => 86,  236 => 82,  232 => 80,  218 => 72,  213 => 69,  206 => 65,  202 => 63,  200 => 62,  196 => 60,  190 => 58,  188 => 57,  184 => 56,  177 => 51,  171 => 47,  165 => 44,  159 => 42,  157 => 41,  152 => 39,  148 => 37,  144 => 36,  141 => 35,  139 => 34,  117 => 15,  110 => 11,  103 => 6,  90 => 5,  66 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Liste des espèces - {{ categorie.nom }}{% endblock %}

{% block body %}
<div class=\"container py-5\">
    <!-- En-tête amélioré -->
    <div class=\"text-center mb-5\">
        <div class=\"d-flex justify-content-center align-items-center mb-3\">
            <i class=\"fas fa-leaf fa-3x text-success me-3\"></i>
            <h1 class=\"display-4 fw-bold text-success mb-0\">{{ categorie.nom }}</h1>
        </div>
        <div class=\"d-flex justify-content-center align-items-center\">
            <span class=\"badge bg-success bg-opacity-10 text-success fs-5 px-3 py-2\">
                <i class=\"fas fa-paw me-2\"></i> {{ especes|length }} espèces
            </span>
        </div>
        <div class=\"divider bg-success mx-auto mt-3\" style=\"width: 80px; height: 3px;\"></div>
    </div>

    <!-- Barre de recherche -->
    <div class=\"row mb-4\">
        <div class=\"col-md-6 mx-auto\">
            <div class=\"input-group shadow-sm rounded-pill\">
                <span class=\"input-group-text bg-success text-white border-0\">
                    <i class=\"fas fa-search\"></i>
                </span>
                <input type=\"text\" id=\"searchInput\" class=\"form-control border-0 rounded-pill\" placeholder=\"Rechercher une espèce...\">
            </div>
        </div>
    </div>

    <!-- Liste des espèces -->
    {% if especes is not empty %}
        <div class=\"row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4\">
            {% for espece in especes %}
                <div class=\"col mb-4\">
                    <div class=\"card h-100 border-0 shadow-sm transition-all position-relative\">
                        <a href=\"{{ path('espece_detail', { slug: espece.slug }) }}\" class=\"text-decoration-none text-dark stretched-link\">
                            <div class=\"card-img-container ratio ratio-16x9 overflow-hidden\">
                                {% if espece.image %}
                                    <img src=\"{{ asset('images/' ~ espece.image) }}\" 
                                         class=\"card-img-top object-fit-cover\" 
                                         alt=\"{{ espece.nom }}\"
                                         loading=\"lazy\">
                                {% else %}
                                    <div class=\"bg-light d-flex align-items-center justify-content-center h-100\">
                                        <i class=\"fas fa-image fa-4x text-muted opacity-25\"></i>
                                    </div>
                                {% endif %}
                            </div>
                        </a>
                        
                        <div class=\"card-body position-relative\">
                            <div class=\"z-index-1\">
                                <h5 class=\"card-title fw-bold text-center\">{{ espece.nom }}</h5>
                                {% if espece.description %}
                                    <p class=\"card-text text-muted\">{{ espece.description|u.truncate(100, '...') }}</p>
                                {% endif %}
                            </div>
                            
                            {% if espece.son %}
                                <div class=\"audio-player mt-3\">
                                    <audio controls class=\"w-100 rounded-pill\" style=\"height: 40px;\">
                                        <source src=\"{{ asset('sons/' ~ espece.son) }}\" type=\"audio/mpeg\">
                                    </audio>
                                </div>
                            {% endif %}
                        </div>
                        
                        <div class=\"card-footer bg-transparent border-top-0 text-center pt-0\">
                            <a href=\"{{ path('espece_detail', { slug: espece.slug }) }}\" 
                               class=\"btn btn-sm btn-outline-success px-3\">
                                <i class=\"fas fa-eye me-1\"></i> Voir détails
                            </a>
                        </div>
                    </div>
                </div>
            {% endfor %}
        </div>
    {% else %}
        <div class=\"text-center py-5 my-5\">
            <i class=\"fas fa-binoculars fa-4x text-muted mb-4 opacity-25\"></i>
            <h3 class=\"text-muted\">Aucune espèce disponible</h3>
            <p class=\"text-muted mb-4\">Il n'y a pas encore d'espèces dans cette catégorie.</p>
            <a href=\"{{ path('home') }}\" class=\"btn btn-success px-4\">
                <i class=\"fas fa-home me-2\"></i> Retour à l'accueil
            </a>
        </div>
    {% endif %}
</div>
{% endblock %}

{% block stylesheets %}
{{ parent() }}
<style>
    /* Styles spécifiques */
    .card {
        border-radius: 0.75rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    
    .card-img-container {
        position: relative;
    }
    
    .object-fit-cover {
        object-fit: cover;
        width: 100%;
        height: 100%;
        transition: transform 0.5s ease;
    }
    
    .card:hover .object-fit-cover {
        transform: scale(1.05);
    }
    
    .transition-all {
        transition: all 0.3s ease;
    }
    
    .divider {
        opacity: 0.5;
    }
    
    .audio-player audio {
        width: 100%;
    }
    
    .audio-player audio::-webkit-media-controls-panel {
        background-color: #f8f9fa;
    }
    
    .audio-player audio::-webkit-media-controls-play-button,
    .audio-player audio::-webkit-media-controls-mute-button {
        background-color: #198754;
        border-radius: 50%;
    }
    
    /* Style pour la recherche */
    #searchInput {
        padding: 0.75rem 1rem;
    }
    
    /* Style pour le message vide */
    .empty-state {
        opacity: 0.7;
    }
    
    .z-index-1 {
        z-index: 1;
    }
</style>
{% endblock %}

{% block javascripts %}
{{ parent() }}
<script>
    // Fonctionnalité de recherche
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const speciesCards = document.querySelectorAll('.col.mb-4');
        
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                
                speciesCards.forEach(card => {
                    const title = card.querySelector('.card-title').textContent.toLowerCase();
                    const description = card.querySelector('.card-text')?.textContent.toLowerCase() || '';
                    
                    if (title.includes(searchTerm) || description.includes(searchTerm)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }
        
        // Gestion des lecteurs audio (un seul à la fois)
        document.querySelectorAll('audio').forEach(audio => {
            audio.addEventListener('play', function() {
                document.querySelectorAll('audio').forEach(otherAudio => {
                    if (otherAudio !== audio && !otherAudio.paused) {
                        otherAudio.pause();
                    }
                });
            });
        });
    });
</script>
{% endblock %}", "categorie/show.html.twig", "/home/salma/ramsar-symfony/templates/categorie/show.html.twig");
    }
}
