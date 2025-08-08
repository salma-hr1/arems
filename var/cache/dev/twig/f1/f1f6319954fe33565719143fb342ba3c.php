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

/* espece/detail.html.twig */
class __TwigTemplate_2a6af42032f6fb1d2d282d2964b18609 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "espece/detail.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "espece/detail.html.twig"));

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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 3, $this->source); })()), "nom", [], "any", false, false, false, 3), "html", null, true);
        yield " | ";
        yield from $this->yieldParentBlock("title", $context, $blocks);
        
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


    <!-- Section principale -->
    <div class=\"row g-4 mb-5\">
        <!-- Image principale -->
        <div class=\"col-lg-5\">
            <div class=\"card border-0 shadow-lg rounded-3 overflow-hidden h-100\">
                ";
        // line 14
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 14, $this->source); })()), "image", [], "any", false, false, false, 14)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 15
            yield "                    <img src=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("images/" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 15, $this->source); })()), "image", [], "any", false, false, false, 15))), "html", null, true);
            yield "\" 
                         class=\"card-img-top img-fluid object-fit-cover\" 
                         alt=\"";
            // line 17
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 17, $this->source); })()), "nom", [], "any", false, false, false, 17), "html", null, true);
            yield "\"
                         style=\"height: 400px;\"
                         loading=\"lazy\">
                ";
        } else {
            // line 21
            yield "                    <div class=\"bg-light d-flex align-items-center justify-content-center\" style=\"height: 400px;\">
                        <i class=\"fas fa-image fa-5x text-muted opacity-25\"></i>
                    </div>
                ";
        }
        // line 25
        yield "                
                ";
        // line 26
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 26, $this->source); })()), "son", [], "any", false, false, false, 26)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 27
            yield "                <div class=\"card-footer bg-transparent border-top-0\">
                    <div class=\"d-flex align-items-center\">
                        <i class=\"fas fa-volume-up text-success me-2 fs-4\"></i>
                        <audio controls class=\"w-100 rounded-pill\">
                            <source src=\"";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("sons/" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 31, $this->source); })()), "son", [], "any", false, false, false, 31))), "html", null, true);
            yield "\" type=\"audio/mpeg\">
                            Votre navigateur ne supporte pas la lecture audio.
                        </audio>
                    </div>
                </div>
                ";
        }
        // line 37
        yield "            </div>
        </div>

        <!-- Informations principales -->
        <div class=\"col-lg-7\">
            <div class=\"card border-0 shadow-sm rounded-3 h-100\">
                <div class=\"card-body\">
                    <h1 class=\"display-5 fw-bold text-success mb-3\">";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 44, $this->source); })()), "nom", [], "any", false, false, false, 44), "html", null, true);
        yield "</h1>
                    
                    ";
        // line 46
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 46, $this->source); })()), "nomScientifique", [], "any", false, false, false, 46)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 47
            yield "                        <h2 class=\"h4 text-muted mb-4\">
                            <em>";
            // line 48
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 48, $this->source); })()), "nomScientifique", [], "any", false, false, false, 48), "html", null, true);
            yield "</em>
                        </h2>
                    ";
        }
        // line 51
        yield "
                    <div class=\"row g-3 mb-4\">
                        ";
        // line 53
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 53, $this->source); })()), "famille", [], "any", false, false, false, 53)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 54
            yield "                        <div class=\"col-md-6\">
                            <div class=\"d-flex align-items-center bg-light p-3 rounded\">
                                <i class=\"fas fa-tree text-success me-3 fs-4\"></i>
                                <div>
                                    <p class=\"mb-0 small text-muted\">Famille</p>
                                    <p class=\"mb-0 fw-bold\">";
            // line 59
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 59, $this->source); })()), "famille", [], "any", false, false, false, 59), "html", null, true);
            yield "</p>
                                </div>
                            </div>
                        </div>
                        ";
        }
        // line 64
        yield "                        
                        ";
        // line 65
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 65, $this->source); })()), "ordre", [], "any", false, false, false, 65)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 66
            yield "                        <div class=\"col-md-6\">
                            <div class=\"d-flex align-items-center bg-light p-3 rounded\">
                                <i class=\"fas fa-layer-group text-success me-3 fs-4\"></i>
                                <div>
                                    <p class=\"mb-0 small text-muted\">Ordre</p>
                                    <p class=\"mb-0 fw-bold\">";
            // line 71
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 71, $this->source); })()), "ordre", [], "any", false, false, false, 71), "html", null, true);
            yield "</p>
                                </div>
                            </div>
                        </div>
                        ";
        }
        // line 76
        yield "                        
                        ";
        // line 77
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 77, $this->source); })()), "conservationStatus", [], "any", false, false, false, 77)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 78
            yield "                        <div class=\"col-12\">
                            <div class=\"d-flex align-items-center bg-light p-3 rounded\">
                                <i class=\"fas fa-shield-alt text-success me-3 fs-4\"></i>
                                <div>
                                    <p class=\"mb-0 small text-muted\">Statut de conservation</p>
                                    <p class=\"mb-0 fw-bold\">";
            // line 83
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 83, $this->source); })()), "conservationStatus", [], "any", false, false, false, 83), "html", null, true);
            yield "</p>
                                </div>
                            </div>
                        </div>
                        ";
        }
        // line 88
        yield "                    </div>
                    
                    ";
        // line 90
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 90, $this->source); })()), "description", [], "any", false, false, false, 90)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 91
            yield "                    <div class=\"mb-4\">
                        <h3 class=\"h5 text-success mb-3\">
                            <i class=\"fas fa-align-left me-2\"></i> Description
                        </h3>
                        <p class=\"mb-0\">";
            // line 95
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 95, $this->source); })()), "description", [], "any", false, false, false, 95), "html", null, true);
            yield "</p>
                    </div>
                    ";
        }
        // line 98
        yield "                </div>
            </div>
        </div>
    </div>

    <!-- Sections supplémentaires -->
    <div class=\"row g-4\">
        ";
        // line 105
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 105, $this->source); })()), "habitat", [], "any", false, false, false, 105)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 106
            yield "        <div class=\"col-md-6\">
            <div class=\"card border-0 shadow-sm rounded-3 h-100\">
                <div class=\"card-body\">
                    <h3 class=\"h5 text-success mb-3\">
                        <i class=\"fas fa-map-marked-alt me-2\"></i> Habitat et répartition
                    </h3>
                    <p class=\"mb-0\">";
            // line 112
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 112, $this->source); })()), "habitat", [], "any", false, false, false, 112), "html", null, true);
            yield "</p>
                </div>
            </div>
        </div>
        ";
        }
        // line 117
        yield "        
        ";
        // line 118
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 118, $this->source); })()), "importanceEcologique", [], "any", false, false, false, 118)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 119
            yield "        <div class=\"col-md-6\">
            <div class=\"card border-0 shadow-sm rounded-3 h-100\">
                <div class=\"card-body\">
                    <h3 class=\"h5 text-success mb-3\">
                        <i class=\"fas fa-seedling me-2\"></i> Importance écologique
                    </h3>
                    <p class=\"mb-0\">";
            // line 125
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["espece"]) || array_key_exists("espece", $context) ? $context["espece"] : (function () { throw new RuntimeError('Variable "espece" does not exist.', 125, $this->source); })()), "importanceEcologique", [], "any", false, false, false, 125), "html", null, true);
            yield "</p>
                </div>
            </div>
        </div>
        ";
        }
        // line 130
        yield "    </div>

    <!-- Galerie optionnelle (si vous ajoutez plus d'images plus tard) -->
    ";
        // line 141
        yield "</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 144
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

        // line 145
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
<style>
    .object-fit-cover {
        object-fit: cover;
        width: 100%;
        height: 100%;
    }
    
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    
    audio {
        height: 40px;
    }
    
    audio::-webkit-media-controls-panel {
        background-color: #f8f9fa;
    }
    
    audio::-webkit-media-controls-play-button,
    audio::-webkit-media-controls-mute-button {
        background-color: #198754;
        border-radius: 50%;
    }
</style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 178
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

        // line 179
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
<script>
    document.addEventListener('DOMContentLoaded', function() {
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
        
        // Animation des cartes au chargement
        const cards = document.querySelectorAll('.card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100 * index);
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
        return "espece/detail.html.twig";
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
        return array (  393 => 179,  380 => 178,  337 => 145,  324 => 144,  312 => 141,  307 => 130,  299 => 125,  291 => 119,  289 => 118,  286 => 117,  278 => 112,  270 => 106,  268 => 105,  259 => 98,  253 => 95,  247 => 91,  245 => 90,  241 => 88,  233 => 83,  226 => 78,  224 => 77,  221 => 76,  213 => 71,  206 => 66,  204 => 65,  201 => 64,  193 => 59,  186 => 54,  184 => 53,  180 => 51,  174 => 48,  171 => 47,  169 => 46,  164 => 44,  155 => 37,  146 => 31,  140 => 27,  138 => 26,  135 => 25,  129 => 21,  122 => 17,  116 => 15,  114 => 14,  104 => 6,  91 => 5,  66 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}{{ espece.nom }} | {{ parent() }}{% endblock %}

{% block body %}
<div class=\"container py-5\">


    <!-- Section principale -->
    <div class=\"row g-4 mb-5\">
        <!-- Image principale -->
        <div class=\"col-lg-5\">
            <div class=\"card border-0 shadow-lg rounded-3 overflow-hidden h-100\">
                {% if espece.image %}
                    <img src=\"{{ asset('images/' ~ espece.image) }}\" 
                         class=\"card-img-top img-fluid object-fit-cover\" 
                         alt=\"{{ espece.nom }}\"
                         style=\"height: 400px;\"
                         loading=\"lazy\">
                {% else %}
                    <div class=\"bg-light d-flex align-items-center justify-content-center\" style=\"height: 400px;\">
                        <i class=\"fas fa-image fa-5x text-muted opacity-25\"></i>
                    </div>
                {% endif %}
                
                {% if espece.son %}
                <div class=\"card-footer bg-transparent border-top-0\">
                    <div class=\"d-flex align-items-center\">
                        <i class=\"fas fa-volume-up text-success me-2 fs-4\"></i>
                        <audio controls class=\"w-100 rounded-pill\">
                            <source src=\"{{ asset('sons/' ~ espece.son) }}\" type=\"audio/mpeg\">
                            Votre navigateur ne supporte pas la lecture audio.
                        </audio>
                    </div>
                </div>
                {% endif %}
            </div>
        </div>

        <!-- Informations principales -->
        <div class=\"col-lg-7\">
            <div class=\"card border-0 shadow-sm rounded-3 h-100\">
                <div class=\"card-body\">
                    <h1 class=\"display-5 fw-bold text-success mb-3\">{{ espece.nom }}</h1>
                    
                    {% if espece.nomScientifique %}
                        <h2 class=\"h4 text-muted mb-4\">
                            <em>{{ espece.nomScientifique }}</em>
                        </h2>
                    {% endif %}

                    <div class=\"row g-3 mb-4\">
                        {% if espece.famille %}
                        <div class=\"col-md-6\">
                            <div class=\"d-flex align-items-center bg-light p-3 rounded\">
                                <i class=\"fas fa-tree text-success me-3 fs-4\"></i>
                                <div>
                                    <p class=\"mb-0 small text-muted\">Famille</p>
                                    <p class=\"mb-0 fw-bold\">{{ espece.famille }}</p>
                                </div>
                            </div>
                        </div>
                        {% endif %}
                        
                        {% if espece.ordre %}
                        <div class=\"col-md-6\">
                            <div class=\"d-flex align-items-center bg-light p-3 rounded\">
                                <i class=\"fas fa-layer-group text-success me-3 fs-4\"></i>
                                <div>
                                    <p class=\"mb-0 small text-muted\">Ordre</p>
                                    <p class=\"mb-0 fw-bold\">{{ espece.ordre }}</p>
                                </div>
                            </div>
                        </div>
                        {% endif %}
                        
                        {% if espece.conservationStatus %}
                        <div class=\"col-12\">
                            <div class=\"d-flex align-items-center bg-light p-3 rounded\">
                                <i class=\"fas fa-shield-alt text-success me-3 fs-4\"></i>
                                <div>
                                    <p class=\"mb-0 small text-muted\">Statut de conservation</p>
                                    <p class=\"mb-0 fw-bold\">{{ espece.conservationStatus }}</p>
                                </div>
                            </div>
                        </div>
                        {% endif %}
                    </div>
                    
                    {% if espece.description %}
                    <div class=\"mb-4\">
                        <h3 class=\"h5 text-success mb-3\">
                            <i class=\"fas fa-align-left me-2\"></i> Description
                        </h3>
                        <p class=\"mb-0\">{{ espece.description }}</p>
                    </div>
                    {% endif %}
                </div>
            </div>
        </div>
    </div>

    <!-- Sections supplémentaires -->
    <div class=\"row g-4\">
        {% if espece.habitat %}
        <div class=\"col-md-6\">
            <div class=\"card border-0 shadow-sm rounded-3 h-100\">
                <div class=\"card-body\">
                    <h3 class=\"h5 text-success mb-3\">
                        <i class=\"fas fa-map-marked-alt me-2\"></i> Habitat et répartition
                    </h3>
                    <p class=\"mb-0\">{{ espece.habitat }}</p>
                </div>
            </div>
        </div>
        {% endif %}
        
        {% if espece.importanceEcologique %}
        <div class=\"col-md-6\">
            <div class=\"card border-0 shadow-sm rounded-3 h-100\">
                <div class=\"card-body\">
                    <h3 class=\"h5 text-success mb-3\">
                        <i class=\"fas fa-seedling me-2\"></i> Importance écologique
                    </h3>
                    <p class=\"mb-0\">{{ espece.importanceEcologique }}</p>
                </div>
            </div>
        </div>
        {% endif %}
    </div>

    <!-- Galerie optionnelle (si vous ajoutez plus d'images plus tard) -->
    {#
    <div class=\"mt-5\">
        <h3 class=\"h4 text-success mb-4\">Galerie photo</h3>
        <div class=\"row g-3\">
            <!-- Ajouter des images supplémentaires ici -->
        </div>
    </div>
    #}
</div>
{% endblock %}

{% block stylesheets %}
{{ parent() }}
<style>
    .object-fit-cover {
        object-fit: cover;
        width: 100%;
        height: 100%;
    }
    
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    
    audio {
        height: 40px;
    }
    
    audio::-webkit-media-controls-panel {
        background-color: #f8f9fa;
    }
    
    audio::-webkit-media-controls-play-button,
    audio::-webkit-media-controls-mute-button {
        background-color: #198754;
        border-radius: 50%;
    }
</style>
{% endblock %}

{% block javascripts %}
{{ parent() }}
<script>
    document.addEventListener('DOMContentLoaded', function() {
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
        
        // Animation des cartes au chargement
        const cards = document.querySelectorAll('.card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100 * index);
        });
    });
</script>
{% endblock %}", "espece/detail.html.twig", "/home/salma/ramsar-symfony/templates/espece/detail.html.twig");
    }
}
