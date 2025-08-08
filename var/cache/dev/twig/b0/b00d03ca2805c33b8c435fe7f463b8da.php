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

/* point_interet/show.html.twig */
class __TwigTemplate_87ec95837a10bbaa9003262f8cd64bac extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "point_interet/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "point_interet/show.html.twig"));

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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["point"]) || array_key_exists("point", $context) ? $context["point"] : (function () { throw new RuntimeError('Variable "point" does not exist.', 3, $this->source); })()), "titre", [], "any", false, false, false, 3), "html", null, true);
        yield " - Détails";
        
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
        yield "<section class=\"py-5 bg-light\">
    <div class=\"container\">
        <div class=\"row mb-4\">
            <div class=\"col-12\">
                <a href=\"";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("parcours_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["parcours"]) || array_key_exists("parcours", $context) ? $context["parcours"] : (function () { throw new RuntimeError('Variable "parcours" does not exist.', 10, $this->source); })()), "slug", [], "any", false, false, false, 10)]), "html", null, true);
        yield "\" class=\"btn btn-outline-secondary mb-3\">
                    <i class=\"bi bi-arrow-left\"></i> Retour au parcours
                </a>
            </div>
        </div>

        <div class=\"row\">
            <div class=\"col-lg-8 mx-auto\">
                <div class=\"card shadow-sm border-0 overflow-hidden\">
                    ";
        // line 19
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["point"]) || array_key_exists("point", $context) ? $context["point"] : (function () { throw new RuntimeError('Variable "point" does not exist.', 19, $this->source); })()), "image", [], "any", false, false, false, 19)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 20
            yield "    <div class=\"card-img-top\">
        <img src=\"";
            // line 21
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("images/" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["point"]) || array_key_exists("point", $context) ? $context["point"] : (function () { throw new RuntimeError('Variable "point" does not exist.', 21, $this->source); })()), "image", [], "any", false, false, false, 21))), "html", null, true);
            yield "\" 
             class=\"img-fluid w-100\"
             alt=\"";
            // line 23
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["point"]) || array_key_exists("point", $context) ? $context["point"] : (function () { throw new RuntimeError('Variable "point" does not exist.', 23, $this->source); })()), "titre", [], "any", false, false, false, 23), "html", null, true);
            yield "\"
             loading=\"lazy\">
    </div>
";
        }
        // line 27
        yield "
                    
                    <div class=\"card-body\">
                        <h1 class=\"display-5 mb-3\">";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["point"]) || array_key_exists("point", $context) ? $context["point"] : (function () { throw new RuntimeError('Variable "point" does not exist.', 30, $this->source); })()), "titre", [], "any", false, false, false, 30), "html", null, true);
        yield "</h1>
                        <div class=\"d-flex gap-3 mb-4\">
                            <span class=\"badge bg-primary rounded-pill\">
                                <i class=\"bi bi-geo-alt me-1\"></i> ";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["parcours"]) || array_key_exists("parcours", $context) ? $context["parcours"] : (function () { throw new RuntimeError('Variable "parcours" does not exist.', 33, $this->source); })()), "nom", [], "any", false, false, false, 33), "html", null, true);
        yield "
                            </span>
                        </div>
                        
                        <div class=\"point-content mb-4\">
                            ";
        // line 38
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["point"]) || array_key_exists("point", $context) ? $context["point"] : (function () { throw new RuntimeError('Variable "point" does not exist.', 38, $this->source); })()), "description", [], "any", false, false, false, 38);
        yield "
                        </div>
                        
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .point-content {
        line-height: 1.8;
        font-size: 1.1rem;
    }
    .point-content img {
        max-width: 100%;
        height: auto;
        margin: 1rem 0;
        border-radius: 0.25rem;
    }
</style>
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
        return "point_interet/show.html.twig";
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
        return array (  155 => 38,  147 => 33,  141 => 30,  136 => 27,  129 => 23,  124 => 21,  121 => 20,  119 => 19,  107 => 10,  101 => 6,  88 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}{{ point.titre }} - Détails{% endblock %}

{% block body %}
<section class=\"py-5 bg-light\">
    <div class=\"container\">
        <div class=\"row mb-4\">
            <div class=\"col-12\">
                <a href=\"{{ path('parcours_show', {'slug': parcours.slug}) }}\" class=\"btn btn-outline-secondary mb-3\">
                    <i class=\"bi bi-arrow-left\"></i> Retour au parcours
                </a>
            </div>
        </div>

        <div class=\"row\">
            <div class=\"col-lg-8 mx-auto\">
                <div class=\"card shadow-sm border-0 overflow-hidden\">
                    {% if point.image %}
    <div class=\"card-img-top\">
        <img src=\"{{ asset('images/' ~ point.image) }}\" 
             class=\"img-fluid w-100\"
             alt=\"{{ point.titre }}\"
             loading=\"lazy\">
    </div>
{% endif %}

                    
                    <div class=\"card-body\">
                        <h1 class=\"display-5 mb-3\">{{ point.titre }}</h1>
                        <div class=\"d-flex gap-3 mb-4\">
                            <span class=\"badge bg-primary rounded-pill\">
                                <i class=\"bi bi-geo-alt me-1\"></i> {{ parcours.nom }}
                            </span>
                        </div>
                        
                        <div class=\"point-content mb-4\">
                            {{ point.description|raw }}
                        </div>
                        
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .point-content {
        line-height: 1.8;
        font-size: 1.1rem;
    }
    .point-content img {
        max-width: 100%;
        height: auto;
        margin: 1rem 0;
        border-radius: 0.25rem;
    }
</style>
{% endblock %}", "point_interet/show.html.twig", "/home/salma/ramsar-symfony/templates/point_interet/show.html.twig");
    }
}
