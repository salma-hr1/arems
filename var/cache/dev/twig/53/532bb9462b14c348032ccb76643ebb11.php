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

/* base.html.twig */
class __TwigTemplate_f30f6d42af33812646714d6635c1a41f extends Template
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

        $this->parent = false;

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>";
        // line 5
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">

    ";
        // line 9
        yield "    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css\" rel=\"stylesheet\">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            background-color: #fefefe;
            font-family: \"Segoe UI\", \"Helvetica Neue\", Arial, sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
            top: 0 !important;
        }

        main {
            flex: 1;
        }

        header {
            background-color: #123c22;
            padding: 1rem 2rem;
        }

        header h1 {
            font-size: 1.8rem;
            color: white;
            margin: 0;
        }

        header nav a {
            color: white !important;
            margin-left: 1rem;
            text-decoration: none;
            font-weight: 500;
        }

        header nav a:hover {
            text-decoration: underline;
        }

        footer {
            background-color: #123c22;
            color: white;
            text-align: center;
            padding: 1rem;
        }

        .list-group-item {
            background-color: #f9f9f9;
            border: none;
        }

        /* Cacher le widget Google Translate */
        .goog-logo-link,
        .goog-te-gadget {
            display: none !important;
        }

        #google_translate_element {
            display: none;
        }
    </style>

    ";
        // line 74
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 75
        yield "</head>
<body>

<div id=\"google_translate_element\"></div>  ";
        // line 79
        yield "
<header class=\"d-flex flex-wrap align-items-center justify-content-between\">
    <div class=\"d-flex align-items-center\">
        <img src=\"";
        // line 82
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/logo1.png"), "html", null, true);
        yield "\" alt=\"Logo\" style=\"height: 60px;\" class=\"me-3\">
        <h1>Site Ramsar Tunisie</h1>
    </div>
    <nav class=\"nav\">
    <a class=\"nav-link\" href=\"";
        // line 86
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home");
        yield "\">Accueil</a>
    <a class=\"nav-link\" href=\"";
        // line 87
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 87, $this->source); })()), "request", [], "any", false, false, false, 87), "get", ["_route"], "method", false, false, false, 87) == "home")) {
            yield "#about";
        } else {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home") . "#about"), "html", null, true);
        }
        yield "\">À propos</a>
    <a class=\"nav-link\" href=\"";
        // line 88
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 88, $this->source); })()), "request", [], "any", false, false, false, 88), "get", ["_route"], "method", false, false, false, 88) == "home")) {
            yield "#biodiversite";
        } else {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home") . "#biodiversite"), "html", null, true);
        }
        yield "\">Biodiversité</a>
    <a class=\"nav-link\" href=\"";
        // line 89
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 89, $this->source); })()), "request", [], "any", false, false, false, 89), "get", ["_route"], "method", false, false, false, 89) == "home")) {
            yield "#actions";
        } else {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home") . "#actions"), "html", null, true);
        }
        yield "\">Actions</a>
    <a class=\"nav-link\" href=\"";
        // line 90
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 90, $this->source); })()), "request", [], "any", false, false, false, 90), "get", ["_route"], "method", false, false, false, 90) == "home")) {
            yield "#sentiers";
        } else {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home") . "#sentiers"), "html", null, true);
        }
        yield "\">Sentiers</a>
    <a class=\"nav-link\" href=\"";
        // line 91
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("contact");
        yield "\">Contact</a>
    <a class=\"nav-link\" href=\"#\" id=\"translate-toggle\">🇬🇧 English</a>
</nav>

</header>

<main class=\"container-fluid px-0\">
    ";
        // line 98
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 99
        yield "</main>

<footer>
    &copy; ";
        // line 102
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " Site Ramsar Tunisie – Tous droits réservés
</footer>

";
        // line 106
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 140
        yield "

</body>
</html>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 5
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

        yield "Site Ramsar Tunisie";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 74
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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 98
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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 106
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

        // line 107
        yield "    <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js\"></script>

    <script src=\"//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit\"></script>

    <script>
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'fr',
                includedLanguages: 'fr,en',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                autoDisplay: false
            }, 'google_translate_element');
        }

        document.addEventListener('DOMContentLoaded', function () {
            let isEnglish = false;

            const toggleBtn = document.getElementById('translate-toggle');

            toggleBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const googleCombo = document.querySelector('.goog-te-combo');

                if (googleCombo) {
                    googleCombo.value = isEnglish ? 'fr' : 'en';
                    googleCombo.dispatchEvent(new Event('change'));
                    toggleBtn.innerText = isEnglish ? '🇬🇧 English' : '🇫🇷 Français';
                    isEnglish = !isEnglish;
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
        return "base.html.twig";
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
        return array (  306 => 107,  293 => 106,  271 => 98,  249 => 74,  226 => 5,  211 => 140,  209 => 106,  203 => 102,  198 => 99,  196 => 98,  186 => 91,  178 => 90,  170 => 89,  162 => 88,  154 => 87,  150 => 86,  143 => 82,  138 => 79,  133 => 75,  131 => 74,  64 => 9,  58 => 5,  52 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>{% block title %}Site Ramsar Tunisie{% endblock %}</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">

    {# Bootstrap 5 CSS (LTR) #}
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css\" rel=\"stylesheet\">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            background-color: #fefefe;
            font-family: \"Segoe UI\", \"Helvetica Neue\", Arial, sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
            top: 0 !important;
        }

        main {
            flex: 1;
        }

        header {
            background-color: #123c22;
            padding: 1rem 2rem;
        }

        header h1 {
            font-size: 1.8rem;
            color: white;
            margin: 0;
        }

        header nav a {
            color: white !important;
            margin-left: 1rem;
            text-decoration: none;
            font-weight: 500;
        }

        header nav a:hover {
            text-decoration: underline;
        }

        footer {
            background-color: #123c22;
            color: white;
            text-align: center;
            padding: 1rem;
        }

        .list-group-item {
            background-color: #f9f9f9;
            border: none;
        }

        /* Cacher le widget Google Translate */
        .goog-logo-link,
        .goog-te-gadget {
            display: none !important;
        }

        #google_translate_element {
            display: none;
        }
    </style>

    {% block stylesheets %}{% endblock %}
</head>
<body>

<div id=\"google_translate_element\"></div>  {# <-- placé ici, juste après <body> #}

<header class=\"d-flex flex-wrap align-items-center justify-content-between\">
    <div class=\"d-flex align-items-center\">
        <img src=\"{{ asset('images/logo1.png') }}\" alt=\"Logo\" style=\"height: 60px;\" class=\"me-3\">
        <h1>Site Ramsar Tunisie</h1>
    </div>
    <nav class=\"nav\">
    <a class=\"nav-link\" href=\"{{ path('home') }}\">Accueil</a>
    <a class=\"nav-link\" href=\"{% if app.request.get('_route') == 'home' %}#about{% else %}{{ path('home') ~ '#about' }}{% endif %}\">À propos</a>
    <a class=\"nav-link\" href=\"{% if app.request.get('_route') == 'home' %}#biodiversite{% else %}{{ path('home') ~ '#biodiversite' }}{% endif %}\">Biodiversité</a>
    <a class=\"nav-link\" href=\"{% if app.request.get('_route') == 'home' %}#actions{% else %}{{ path('home') ~ '#actions' }}{% endif %}\">Actions</a>
    <a class=\"nav-link\" href=\"{% if app.request.get('_route') == 'home' %}#sentiers{% else %}{{ path('home') ~ '#sentiers' }}{% endif %}\">Sentiers</a>
    <a class=\"nav-link\" href=\"{{ path('contact') }}\">Contact</a>
    <a class=\"nav-link\" href=\"#\" id=\"translate-toggle\">🇬🇧 English</a>
</nav>

</header>

<main class=\"container-fluid px-0\">
    {% block body %}{% endblock %}
</main>

<footer>
    &copy; {{ \"now\"|date(\"Y\") }} Site Ramsar Tunisie – Tous droits réservés
</footer>

{# Scripts placés en fin de body pour de meilleures performances #}
{% block javascripts %}
    <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js\"></script>

    <script src=\"//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit\"></script>

    <script>
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'fr',
                includedLanguages: 'fr,en',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                autoDisplay: false
            }, 'google_translate_element');
        }

        document.addEventListener('DOMContentLoaded', function () {
            let isEnglish = false;

            const toggleBtn = document.getElementById('translate-toggle');

            toggleBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const googleCombo = document.querySelector('.goog-te-combo');

                if (googleCombo) {
                    googleCombo.value = isEnglish ? 'fr' : 'en';
                    googleCombo.dispatchEvent(new Event('change'));
                    toggleBtn.innerText = isEnglish ? '🇬🇧 English' : '🇫🇷 Français';
                    isEnglish = !isEnglish;
                }
            });
        });
    </script>
{% endblock %}


</body>
</html>
", "base.html.twig", "/home/salma/ramsar-symfony/templates/base.html.twig");
    }
}
