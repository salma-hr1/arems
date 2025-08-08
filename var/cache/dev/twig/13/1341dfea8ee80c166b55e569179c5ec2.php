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

/* action/detail.html.twig */
class __TwigTemplate_a758d4608df498f7bc2145c166ac65c9 extends Template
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
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "action/detail.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "action/detail.html.twig"));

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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 3, $this->source); })()), "titre", [], "any", false, false, false, 3), "html", null, true);
        yield " | Actions Environnementales";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "    ";
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
    <style>
        /* Style de l'en-tête */
        .action-header {
            background: linear-gradient(rgba(0, 80, 30, 0.85), rgba(0, 60, 20, 0.85)), 
                        url('";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/nature-bg.jpg"), "html", null, true);
        yield "') center/cover;
            color: white;
            padding: 5rem 0;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }
        
        .action-header::before {
            content: '';
            position: absolute;
            bottom: -50px;
            left: 0;
            width: 100%;
            height: 100px;
            background: white;
            transform: skewY(-3deg);
            z-index: 1;
        }
        
        /* Style des cartes */
        .card-action {
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }
        
        .card-action:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.12);
        }
        
        /* Style des images */
        .gallery-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .gallery-img {
            width: 100%;
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        
        .gallery-img:hover {
            transform: scale(1.03);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* Style des badges */
        .info-badge {
            background: rgba(25, 135, 84, 0.1);
            color: #198754;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
        }
        
        /* Style du zoom d'image */
        #img-zoom-overlay {
            display: none;
            position: fixed;
            top: 0; 
            left: 0;
            width: 100vw; 
            height: 100vh;
            background: rgba(0,0,0,0.9);
            justify-content: center;
            align-items: center;
            z-index: 1050;
            cursor: zoom-out;
            backdrop-filter: blur(5px);
        }
        
        #img-zoomed {
            max-width: 90vw;
            max-height: 90vh;
            border-radius: 12px;
            box-shadow: 0 0 40px rgba(255,255,255,0.2);
            animation: zoomIn 0.3s ease;
        }
        
        @keyframes zoomIn {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        
        /* Style responsive */
        @media (max-width: 768px) {
            .action-header {
                padding: 3rem 0;
            }
            
            .gallery-container {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
        }
    </style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 122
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

        // line 123
        yield "<!-- En-tête avec effet parallaxe -->
<div class=\"action-header\">
    <div class=\"container position-relative\" style=\"z-index: 2;\">
        <div class=\"row justify-content-center\">
            <div class=\"col-lg-10 text-center\">
                <h1 class=\"display-4 fw-bold mb-4\">";
        // line 128
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 128, $this->source); })()), "titre", [], "any", false, false, false, 128), "html", null, true);
        yield "</h1>
                
                <a href=\"#action-content\" class=\"btn btn-light btn-lg rounded-pill px-4\">
                    <i class=\"fas fa-arrow-down me-2\"></i> Découvrir
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Contenu principal -->
<div class=\"container mb-5\" id=\"action-content\">
    <div class=\"row justify-content-center\">
        <div class=\"col-lg-10\">
            <!-- Description générale -->
            <div class=\"card card-action mb-5\">
                <div class=\"card-body p-4 p-md-5\">
                    <div class=\"d-flex align-items-center mb-4\">
                        <div class=\"bg-success p-3 rounded-circle me-4\">
                            <i class=\"fas fa-info-circle fa-lg text-white\"></i>
                        </div>
                        <h2 class=\"h3 mb-0\">Description de l'action</h2>
                    </div>
                    
                    ";
        // line 152
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 152, $this->source); })()), "description", [], "any", false, false, false, 152)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 153
            yield "                        <div class=\"fs-5 text-muted lh-base\">
                            ";
            // line 154
            yield Twig\Extension\CoreExtension::nl2br($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 154, $this->source); })()), "description", [], "any", false, false, false, 154), "html", null, true));
            yield "
                        </div>
                    ";
        } else {
            // line 157
            yield "                        <p class=\"text-muted fst-italic\">Aucune description disponible pour cette action.</p>
                    ";
        }
        // line 159
        yield "                </div>
            </div>

            <!-- Détails de l'action -->
            ";
        // line 163
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["details"]) || array_key_exists("details", $context) ? $context["details"] : (function () { throw new RuntimeError('Variable "details" does not exist.', 163, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["detail"]) {
            // line 164
            yield "                <div class=\"card card-action mb-5\">
                    <div class=\"card-body p-4 p-md-5\">
                        <div class=\"d-flex align-items-center mb-4\">
                            <div class=\"bg-success p-3 rounded-circle me-4\">
                                <i class=\"fas fa-";
            // line 168
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 168) == 1)) ? ("leaf") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 168) == 2)) ? ("water") : ("seedling"))));
            yield " fa-lg text-white\"></i>
                            </div>
                            <h2 class=\"h3 mb-0\">";
            // line 170
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["detail"], "titre", [], "any", false, false, false, 170), "html", null, true);
            yield "</h2>
                        </div>
                        
                        <div class=\"fs-5 text-muted lh-base mb-4\">
                            ";
            // line 174
            yield Twig\Extension\CoreExtension::nl2br($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["detail"], "contenu", [], "any", false, false, false, 174), "html", null, true));
            yield "
                        </div>
                        
                        ";
            // line 177
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["detail"], "images", [], "any", false, false, false, 177)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 178
                yield "                            <h5 class=\"h6 text-success mb-3\">
                                <i class=\"fas fa-images me-2\"></i> Galerie photo
                            </h5>
                            <div class=\"gallery-container\">
                                ";
                // line 182
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::split($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["detail"], "images", [], "any", false, false, false, 182), ","));
                foreach ($context['_seq'] as $context["_key"] => $context["img"]) {
                    // line 183
                    yield "                                    <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("/images/" . Twig\Extension\CoreExtension::trim($context["img"]))), "html", null, true);
                    yield "\"
                                         alt=\"Image de ";
                    // line 184
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["detail"], "titre", [], "any", false, false, false, 184), "html", null, true);
                    yield "\"
                                         class=\"gallery-img\"
                                         onclick=\"openZoom('";
                    // line 186
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("/images/" . Twig\Extension\CoreExtension::trim($context["img"]))), "html", null, true);
                    yield "')\">
                                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['img'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 188
                yield "                            </div>
                        ";
            }
            // line 190
            yield "                    </div>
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
        unset($context['_seq'], $context['_key'], $context['detail'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 193
        yield "
        </div>
    </div>
</div>

<!-- Overlay pour zoom d'image -->
<div id=\"img-zoom-overlay\" onclick=\"closeZoom()\">
    <img src=\"\" alt=\"Image agrandie\" id=\"img-zoomed\">
</div>

<script>
    function openZoom(src) {
        const overlay = document.getElementById('img-zoom-overlay');
        const img = document.getElementById('img-zoomed');
        img.src = src;
        overlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeZoom() {
        const overlay = document.getElementById('img-zoom-overlay');
        overlay.style.display = 'none';
        document.getElementById('img-zoomed').src = '';
        document.body.style.overflow = 'auto';
    }
    
    // Fermer avec la touche ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === \"Escape\") {
            closeZoom();
        }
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
        return "action/detail.html.twig";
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
        return array (  391 => 193,  375 => 190,  371 => 188,  363 => 186,  358 => 184,  353 => 183,  349 => 182,  343 => 178,  341 => 177,  335 => 174,  328 => 170,  323 => 168,  317 => 164,  300 => 163,  294 => 159,  290 => 157,  284 => 154,  281 => 153,  279 => 152,  252 => 128,  245 => 123,  232 => 122,  111 => 11,  102 => 6,  89 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}{{ action.titre }} | Actions Environnementales{% endblock %}

{% block stylesheets %}
    {{ parent() }}
    <style>
        /* Style de l'en-tête */
        .action-header {
            background: linear-gradient(rgba(0, 80, 30, 0.85), rgba(0, 60, 20, 0.85)), 
                        url('{{ asset(\"images/nature-bg.jpg\") }}') center/cover;
            color: white;
            padding: 5rem 0;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }
        
        .action-header::before {
            content: '';
            position: absolute;
            bottom: -50px;
            left: 0;
            width: 100%;
            height: 100px;
            background: white;
            transform: skewY(-3deg);
            z-index: 1;
        }
        
        /* Style des cartes */
        .card-action {
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }
        
        .card-action:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.12);
        }
        
        /* Style des images */
        .gallery-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .gallery-img {
            width: 100%;
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        
        .gallery-img:hover {
            transform: scale(1.03);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* Style des badges */
        .info-badge {
            background: rgba(25, 135, 84, 0.1);
            color: #198754;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
        }
        
        /* Style du zoom d'image */
        #img-zoom-overlay {
            display: none;
            position: fixed;
            top: 0; 
            left: 0;
            width: 100vw; 
            height: 100vh;
            background: rgba(0,0,0,0.9);
            justify-content: center;
            align-items: center;
            z-index: 1050;
            cursor: zoom-out;
            backdrop-filter: blur(5px);
        }
        
        #img-zoomed {
            max-width: 90vw;
            max-height: 90vh;
            border-radius: 12px;
            box-shadow: 0 0 40px rgba(255,255,255,0.2);
            animation: zoomIn 0.3s ease;
        }
        
        @keyframes zoomIn {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        
        /* Style responsive */
        @media (max-width: 768px) {
            .action-header {
                padding: 3rem 0;
            }
            
            .gallery-container {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
        }
    </style>
{% endblock %}

{% block body %}
<!-- En-tête avec effet parallaxe -->
<div class=\"action-header\">
    <div class=\"container position-relative\" style=\"z-index: 2;\">
        <div class=\"row justify-content-center\">
            <div class=\"col-lg-10 text-center\">
                <h1 class=\"display-4 fw-bold mb-4\">{{ action.titre }}</h1>
                
                <a href=\"#action-content\" class=\"btn btn-light btn-lg rounded-pill px-4\">
                    <i class=\"fas fa-arrow-down me-2\"></i> Découvrir
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Contenu principal -->
<div class=\"container mb-5\" id=\"action-content\">
    <div class=\"row justify-content-center\">
        <div class=\"col-lg-10\">
            <!-- Description générale -->
            <div class=\"card card-action mb-5\">
                <div class=\"card-body p-4 p-md-5\">
                    <div class=\"d-flex align-items-center mb-4\">
                        <div class=\"bg-success p-3 rounded-circle me-4\">
                            <i class=\"fas fa-info-circle fa-lg text-white\"></i>
                        </div>
                        <h2 class=\"h3 mb-0\">Description de l'action</h2>
                    </div>
                    
                    {% if action.description %}
                        <div class=\"fs-5 text-muted lh-base\">
                            {{ action.description|nl2br }}
                        </div>
                    {% else %}
                        <p class=\"text-muted fst-italic\">Aucune description disponible pour cette action.</p>
                    {% endif %}
                </div>
            </div>

            <!-- Détails de l'action -->
            {% for detail in details %}
                <div class=\"card card-action mb-5\">
                    <div class=\"card-body p-4 p-md-5\">
                        <div class=\"d-flex align-items-center mb-4\">
                            <div class=\"bg-success p-3 rounded-circle me-4\">
                                <i class=\"fas fa-{{ loop.index == 1 ? 'leaf' : (loop.index == 2 ? 'water' : 'seedling') }} fa-lg text-white\"></i>
                            </div>
                            <h2 class=\"h3 mb-0\">{{ detail.titre }}</h2>
                        </div>
                        
                        <div class=\"fs-5 text-muted lh-base mb-4\">
                            {{ detail.contenu|nl2br }}
                        </div>
                        
                        {% if detail.images %}
                            <h5 class=\"h6 text-success mb-3\">
                                <i class=\"fas fa-images me-2\"></i> Galerie photo
                            </h5>
                            <div class=\"gallery-container\">
                                {% for img in detail.images|split(',') %}
                                    <img src=\"{{ asset('/images/' ~ img|trim) }}\"
                                         alt=\"Image de {{ detail.titre }}\"
                                         class=\"gallery-img\"
                                         onclick=\"openZoom('{{ asset('/images/' ~ img|trim) }}')\">
                                {% endfor %}
                            </div>
                        {% endif %}
                    </div>
                </div>
            {% endfor %}

        </div>
    </div>
</div>

<!-- Overlay pour zoom d'image -->
<div id=\"img-zoom-overlay\" onclick=\"closeZoom()\">
    <img src=\"\" alt=\"Image agrandie\" id=\"img-zoomed\">
</div>

<script>
    function openZoom(src) {
        const overlay = document.getElementById('img-zoom-overlay');
        const img = document.getElementById('img-zoomed');
        img.src = src;
        overlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeZoom() {
        const overlay = document.getElementById('img-zoom-overlay');
        overlay.style.display = 'none';
        document.getElementById('img-zoomed').src = '';
        document.body.style.overflow = 'auto';
    }
    
    // Fermer avec la touche ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === \"Escape\") {
            closeZoom();
        }
    });
</script>
{% endblock %}", "action/detail.html.twig", "/home/salma/ramsar-symfony/templates/action/detail.html.twig");
    }
}
