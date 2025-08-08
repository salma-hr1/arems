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

/* parcours/show.html.twig */
class __TwigTemplate_3c50e9b813a64b2f64ee9be352d1d805 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "parcours/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "parcours/show.html.twig"));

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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["parcours"]) || array_key_exists("parcours", $context) ? $context["parcours"] : (function () { throw new RuntimeError('Variable "parcours" does not exist.', 3, $this->source); })()), "nom", [], "any", false, false, false, 3), "html", null, true);
        yield " - Sentier écologique | ";
        yield from $this->yieldParentBlock("title", $context, $blocks);
        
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
    <link rel=\"stylesheet\" href=\"https://unpkg.com/leaflet@1.9.4/dist/leaflet.css\" />
    <style>
        /* Style général */
        .parcours-header {
            background: linear-gradient(rgba(0, 80, 30, 0.85), rgba(0, 60, 20, 0.85)), 
                        url('";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/trail-bg.jpg"), "html", null, true);
        yield "') center/cover;
            color: white;
            padding: 5rem 0;
            position: relative;
            margin-bottom: 3rem;
        }
        
        /* Style de la carte */
        #parcours-map {
            height: 500px;
            border-radius: 12px;
            z-index: 1;
        }
        
        .leaflet-container {
            font-family: inherit;
        }
        
        .leaflet-popup-content-wrapper {
            border-radius: 8px;
        }
        
        .leaflet-popup-content h3 {
            color: #198754;
            margin-top: 0;
        }
        
        /* Style du tracé */
        .leaflet-interactive {
            stroke: #198754;
            stroke-width: 4;
            stroke-opacity: 1;
            fill-opacity: 0;
        }
        
        /* Style des marqueurs */
        .custom-marker {
            background-color: #198754;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        /* Légende de la carte */
        .map-legend {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .legend-color {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            border-radius: 4px;
        }
    </style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 80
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

        // line 81
        yield "<div class=\"parcours-header\">
    <div class=\"container position-relative\" style=\"z-index: 2;\">
        <div class=\"row justify-content-center\">
            <div class=\"col-lg-10 text-center\">
                <h1 class=\"display-4 fw-bold mb-4\">";
        // line 85
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["parcours"]) || array_key_exists("parcours", $context) ? $context["parcours"] : (function () { throw new RuntimeError('Variable "parcours" does not exist.', 85, $this->source); })()), "nom", [], "any", false, false, false, 85), "html", null, true);
        yield "</h1>
                
                <div class=\"d-flex flex-wrap justify-content-center gap-3 mb-4\">
                    ";
        // line 88
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["parcours"]) || array_key_exists("parcours", $context) ? $context["parcours"] : (function () { throw new RuntimeError('Variable "parcours" does not exist.', 88, $this->source); })()), "duree", [], "any", false, false, false, 88)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 89
            yield "                        <span class=\"info-badge\">
                            <i class=\"fas fa-clock me-2\"></i> 
                            ";
            // line 91
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["parcours"]) || array_key_exists("parcours", $context) ? $context["parcours"] : (function () { throw new RuntimeError('Variable "parcours" does not exist.', 91, $this->source); })()), "duree", [], "any", false, false, false, 91), "html", null, true);
            yield "
                        </span>
                    ";
        }
        // line 94
        yield "                    
                    ";
        // line 95
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["parcours"]) || array_key_exists("parcours", $context) ? $context["parcours"] : (function () { throw new RuntimeError('Variable "parcours" does not exist.', 95, $this->source); })()), "difficulte", [], "any", false, false, false, 95)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 96
            yield "                        <span class=\"info-badge\">
                            <i class=\"fas fa-tachometer-alt me-2\"></i> 
                            ";
            // line 98
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["parcours"]) || array_key_exists("parcours", $context) ? $context["parcours"] : (function () { throw new RuntimeError('Variable "parcours" does not exist.', 98, $this->source); })()), "difficulte", [], "any", false, false, false, 98), "html", null, true);
            yield "
                        </span>
                    ";
        }
        // line 101
        yield "                    
                   
                </div>
            </div>
        </div>
    </div>
</div>
<div class=\"container py-4\">
    <div class=\"row\">
        <div class=\"col-12\">
            <h2 class=\"h3 mb-4 section-title\">Points d'intérêt</h2>
            
            ";
        // line 113
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["points"]) || array_key_exists("points", $context) ? $context["points"] : (function () { throw new RuntimeError('Variable "points" does not exist.', 113, $this->source); })())) > 0)) {
            // line 114
            yield "                <div class=\"row g-4\">
                    ";
            // line 115
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["points"]) || array_key_exists("points", $context) ? $context["points"] : (function () { throw new RuntimeError('Variable "points" does not exist.', 115, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["point"]) {
                // line 116
                yield "                        <div class=\"col-md-6 col-lg-4\">
                            <div class=\"point-card\" data-point-id=\"";
                // line 117
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["point"], "id", [], "any", false, false, false, 117), "html", null, true);
                yield "\">
                                <div class=\"card-img-container\">
                                    ";
                // line 119
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["point"], "image", [], "any", false, false, false, 119)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 120
                    yield "                                        <div class=\"card-img-top overflow-hidden\" style=\"height: 200px;\">

                                        <img src=\"";
                    // line 122
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("images/" . CoreExtension::getAttribute($this->env, $this->source, $context["point"], "image", [], "any", false, false, false, 122))), "html", null, true);
                    yield "\" 
                                                 class=\"img-fluid w-100 h-100 object-fit-cover\"
                                             alt=\"";
                    // line 124
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["point"], "titre", [], "any", false, false, false, 124), "html", null, true);
                    yield "\"
                                             loading=\"lazy\">
                                                                                     </div>

                                    ";
                } else {
                    // line 129
                    yield "                                        <div class=\"bg-light d-flex align-items-center justify-content-center h-100\">
                                            <i class=\"fas fa-image fa-3x text-muted opacity-25\"></i>
                                        </div>
                                    ";
                }
                // line 133
                yield "                                    
                                </div>
                                <div class=\"card-body\">
                                    <h3 class=\"h5 card-title text-success\">";
                // line 136
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["point"], "titre", [], "any", false, false, false, 136), "html", null, true);
                yield "</h3>
                                    <p class=\"card-text text-muted\">";
                // line 137
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(CoreExtension::getAttribute($this->env, $this->source, $context["point"], "description", [], "any", false, false, false, 137)), "truncate", [150, "..."], "method", false, false, false, 137), "html", null, true);
                yield "</p>
                                </div>
                                <div class=\"card-footer bg-transparent border-0\">
                                    <button class=\"btn btn-outline-success rounded-pill zoom-to-point\"
                                            data-point-id=\"";
                // line 141
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["point"], "id", [], "any", false, false, false, 141), "html", null, true);
                yield "\">
                                        <i class=\"fas fa-map-marker-alt me-2\"></i> Voir sur la carte
                                    </button>
                                </div>
                            </div>
                        </div>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['point'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 148
            yield "                </div>
            ";
        } else {
            // line 150
            yield "                <div class=\"alert alert-warning text-center py-5 my-4\">
                    <i class=\"fas fa-binoculars fa-3x d-block mb-3 text-warning\"></i>
                    <h3 class=\"h4 mb-3\">Aucun point d'intérêt trouvé</h3>
                    <p class=\"mb-0\">Ce sentier ne contient pas encore de points d'intérêt.</p>
                </div>
            ";
        }
        // line 156
        yield "        </div>
    </div>
</div>



<!-- Carte du parcours -->
<div class=\"container py-4\">
    <div class=\"row\">
        <div class=\"col-12\">
            <div class=\"card border-0 shadow-sm mb-5\">
                <div class=\"card-body p-0\">
                    <div id=\"parcours-map\"></div>
                </div>
                <div class=\"card-footer bg-white border-0\">
                    <div class=\"d-flex justify-content-between align-items-center flex-wrap\">
                        <div class=\"map-legend\">
                            <h4 class=\"h6 mb-3\">Légende :</h4>
                            <div class=\"legend-item\">
                                <div class=\"legend-color bg-success\"></div>
                                <span>Sentier principal</span>
                            </div>
                            <div class=\"legend-item\">
                                <div class=\"legend-color bg-primary\" style=\"border-radius: 50%;\"></div>
                                <span>Points d'intérêt</span>
                            </div>
                            <div class=\"legend-item\">
                                <div class=\"legend-color bg-warning\"></div>
                                <span>Parking</span>
                            </div>
                        </div>
                        <div class=\"mt-3 mt-md-0\">
                            <button id=\"zoom-to-trail\" class=\"btn btn-outline-success me-2\">
                                <i class=\"fas fa-expand me-1\"></i> Zoom sur le parcours
                            </button>
                            <button id=\"locate-me\" class=\"btn btn-success\">
                                <i class=\"fas fa-location-arrow me-1\"></i> Ma position
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts pour la carte -->
<script src=\"https://unpkg.com/leaflet@1.9.4/dist/leaflet.js\"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const parcoursCoords = [
        [34.1, 9.1],
        [34.2, 9.15],
        [34.25, 9.2],
        [34.3, 9.25],
        [34.35, 9.3]
    ];
    
    // Points d'intérêt (exemple - à remplacer par vos données)
    const pointsInteret = [
        ";
        // line 216
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["points"]) || array_key_exists("points", $context) ? $context["points"] : (function () { throw new RuntimeError('Variable "points" does not exist.', 216, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["point"]) {
            // line 217
            yield "        {
            id: ";
            // line 218
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["point"], "id", [], "any", false, false, false, 218), "html", null, true);
            yield ",
            title: \"";
            // line 219
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["point"], "titre", [], "any", false, false, false, 219), "html", null, true);
            yield "\",
            description: \"";
            // line 220
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(CoreExtension::getAttribute($this->env, $this->source, $context["point"], "description", [], "any", false, false, false, 220)), "truncate", [100, "..."], "method", false, false, false, 220), "html", null, true);
            yield "\",
            coords: [34.1 + Math.random() * 0.3, 9.1 + Math.random() * 0.3], // Coordonnées aléatoires pour l'exemple
            image: \"";
            // line 222
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["point"], "image", [], "any", false, false, false, 222)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("images/" . CoreExtension::getAttribute($this->env, $this->source, $context["point"], "image", [], "any", false, false, false, 222))), "html", null, true);
            }
            yield "\"
        },
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['point'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 225
        yield "    ];
    
    // Initialisation de la carte
    const map = L.map('parcours-map').setView([34.2, 9.2], 12);
    
    // Ajout des tuiles OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href=\"https://www.openstreetmap.org/copyright\">OpenStreetMap</a>'
    }).addTo(map);
    
    // Tracé du parcours
    const parcoursLine = L.polyline(parcoursCoords, {
        color: '#198754',
        weight: 6,
        opacity: 0.8,
        dashArray: '10, 10'
    }).addTo(map);
    
    // Ajustement de la vue pour voir tout le parcours
    map.fitBounds(parcoursLine.getBounds(), { padding: [50, 50] });
    
    // Ajout des marqueurs pour les points d'intérêt
    const markers = {};
    pointsInteret.forEach(point => {
        const marker = L.marker(point.coords, {
            icon: L.divIcon({
                className: 'custom-marker',
                iconSize: [24, 24]
            })
        }).addTo(map);
        
        let popupContent = `<h3>\${point.title}</h3>`;
        if (point.description) popupContent += `<p>\${point.description}</p>`;
        if (point.image) popupContent += `<img src=\"\${point.image}\" style=\"max-width:100%;max-height:150px;border-radius:4px;margin-top:10px;\">`;
        
        marker.bindPopup(popupContent);
        markers[point.id] = marker;
    });
    
    // Bouton \"Zoom sur le parcours\"
    document.getElementById('zoom-to-trail').addEventListener('click', function() {
        map.fitBounds(parcoursLine.getBounds(), { padding: [50, 50] });
    });
    
    // Bouton \"Ma position\"
    document.getElementById('locate-me').addEventListener('click', function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                const { latitude, longitude } = position.coords;
                map.setView([latitude, longitude], 15);
                L.marker([latitude, longitude], {
                    icon: L.divIcon({
                        className: 'current-location-marker',
                        html: '<i class=\"fas fa-circle\" style=\"color:#dc3545;font-size:24px;\"></i>',
                        iconSize: [24, 24]
                    })
                }).addTo(map).bindPopup(\"Votre position actuelle\").openPopup();
            });
        } else {
            alert(\"La géolocalisation n'est pas supportée par votre navigateur.\");
        }
    });
    
    // Boutons \"Voir sur la carte\" dans les cartes de points
    document.querySelectorAll('.zoom-to-point').forEach(button => {
        button.addEventListener('click', function() {
            const pointId = parseInt(this.dataset.pointId);
            const marker = markers[pointId];
            if (marker) {
                map.setView(marker.getLatLng(), 15);
                marker.openPopup();
            }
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
        return "parcours/show.html.twig";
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
        return array (  433 => 225,  422 => 222,  417 => 220,  413 => 219,  409 => 218,  406 => 217,  402 => 216,  340 => 156,  332 => 150,  328 => 148,  315 => 141,  308 => 137,  304 => 136,  299 => 133,  293 => 129,  285 => 124,  280 => 122,  276 => 120,  274 => 119,  269 => 117,  266 => 116,  262 => 115,  259 => 114,  257 => 113,  243 => 101,  237 => 98,  233 => 96,  231 => 95,  228 => 94,  222 => 91,  218 => 89,  216 => 88,  210 => 85,  204 => 81,  191 => 80,  113 => 12,  103 => 6,  90 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}{{ parcours.nom }} - Sentier écologique | {{ parent() }}{% endblock %}

{% block stylesheets %}
    {{ parent() }}
    <link rel=\"stylesheet\" href=\"https://unpkg.com/leaflet@1.9.4/dist/leaflet.css\" />
    <style>
        /* Style général */
        .parcours-header {
            background: linear-gradient(rgba(0, 80, 30, 0.85), rgba(0, 60, 20, 0.85)), 
                        url('{{ asset(\"images/trail-bg.jpg\") }}') center/cover;
            color: white;
            padding: 5rem 0;
            position: relative;
            margin-bottom: 3rem;
        }
        
        /* Style de la carte */
        #parcours-map {
            height: 500px;
            border-radius: 12px;
            z-index: 1;
        }
        
        .leaflet-container {
            font-family: inherit;
        }
        
        .leaflet-popup-content-wrapper {
            border-radius: 8px;
        }
        
        .leaflet-popup-content h3 {
            color: #198754;
            margin-top: 0;
        }
        
        /* Style du tracé */
        .leaflet-interactive {
            stroke: #198754;
            stroke-width: 4;
            stroke-opacity: 1;
            fill-opacity: 0;
        }
        
        /* Style des marqueurs */
        .custom-marker {
            background-color: #198754;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        /* Légende de la carte */
        .map-legend {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .legend-color {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            border-radius: 4px;
        }
    </style>
{% endblock %}

{% block body %}
<div class=\"parcours-header\">
    <div class=\"container position-relative\" style=\"z-index: 2;\">
        <div class=\"row justify-content-center\">
            <div class=\"col-lg-10 text-center\">
                <h1 class=\"display-4 fw-bold mb-4\">{{ parcours.nom }}</h1>
                
                <div class=\"d-flex flex-wrap justify-content-center gap-3 mb-4\">
                    {% if parcours.duree %}
                        <span class=\"info-badge\">
                            <i class=\"fas fa-clock me-2\"></i> 
                            {{ parcours.duree }}
                        </span>
                    {% endif %}
                    
                    {% if parcours.difficulte %}
                        <span class=\"info-badge\">
                            <i class=\"fas fa-tachometer-alt me-2\"></i> 
                            {{ parcours.difficulte }}
                        </span>
                    {% endif %}
                    
                   
                </div>
            </div>
        </div>
    </div>
</div>
<div class=\"container py-4\">
    <div class=\"row\">
        <div class=\"col-12\">
            <h2 class=\"h3 mb-4 section-title\">Points d'intérêt</h2>
            
            {% if points|length > 0 %}
                <div class=\"row g-4\">
                    {% for point in points %}
                        <div class=\"col-md-6 col-lg-4\">
                            <div class=\"point-card\" data-point-id=\"{{ point.id }}\">
                                <div class=\"card-img-container\">
                                    {% if point.image %}
                                        <div class=\"card-img-top overflow-hidden\" style=\"height: 200px;\">

                                        <img src=\"{{ asset('images/' ~ point.image) }}\" 
                                                 class=\"img-fluid w-100 h-100 object-fit-cover\"
                                             alt=\"{{ point.titre }}\"
                                             loading=\"lazy\">
                                                                                     </div>

                                    {% else %}
                                        <div class=\"bg-light d-flex align-items-center justify-content-center h-100\">
                                            <i class=\"fas fa-image fa-3x text-muted opacity-25\"></i>
                                        </div>
                                    {% endif %}
                                    
                                </div>
                                <div class=\"card-body\">
                                    <h3 class=\"h5 card-title text-success\">{{ point.titre }}</h3>
                                    <p class=\"card-text text-muted\">{{ point.description|u.truncate(150, '...') }}</p>
                                </div>
                                <div class=\"card-footer bg-transparent border-0\">
                                    <button class=\"btn btn-outline-success rounded-pill zoom-to-point\"
                                            data-point-id=\"{{ point.id }}\">
                                        <i class=\"fas fa-map-marker-alt me-2\"></i> Voir sur la carte
                                    </button>
                                </div>
                            </div>
                        </div>
                    {% endfor %}
                </div>
            {% else %}
                <div class=\"alert alert-warning text-center py-5 my-4\">
                    <i class=\"fas fa-binoculars fa-3x d-block mb-3 text-warning\"></i>
                    <h3 class=\"h4 mb-3\">Aucun point d'intérêt trouvé</h3>
                    <p class=\"mb-0\">Ce sentier ne contient pas encore de points d'intérêt.</p>
                </div>
            {% endif %}
        </div>
    </div>
</div>



<!-- Carte du parcours -->
<div class=\"container py-4\">
    <div class=\"row\">
        <div class=\"col-12\">
            <div class=\"card border-0 shadow-sm mb-5\">
                <div class=\"card-body p-0\">
                    <div id=\"parcours-map\"></div>
                </div>
                <div class=\"card-footer bg-white border-0\">
                    <div class=\"d-flex justify-content-between align-items-center flex-wrap\">
                        <div class=\"map-legend\">
                            <h4 class=\"h6 mb-3\">Légende :</h4>
                            <div class=\"legend-item\">
                                <div class=\"legend-color bg-success\"></div>
                                <span>Sentier principal</span>
                            </div>
                            <div class=\"legend-item\">
                                <div class=\"legend-color bg-primary\" style=\"border-radius: 50%;\"></div>
                                <span>Points d'intérêt</span>
                            </div>
                            <div class=\"legend-item\">
                                <div class=\"legend-color bg-warning\"></div>
                                <span>Parking</span>
                            </div>
                        </div>
                        <div class=\"mt-3 mt-md-0\">
                            <button id=\"zoom-to-trail\" class=\"btn btn-outline-success me-2\">
                                <i class=\"fas fa-expand me-1\"></i> Zoom sur le parcours
                            </button>
                            <button id=\"locate-me\" class=\"btn btn-success\">
                                <i class=\"fas fa-location-arrow me-1\"></i> Ma position
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts pour la carte -->
<script src=\"https://unpkg.com/leaflet@1.9.4/dist/leaflet.js\"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const parcoursCoords = [
        [34.1, 9.1],
        [34.2, 9.15],
        [34.25, 9.2],
        [34.3, 9.25],
        [34.35, 9.3]
    ];
    
    // Points d'intérêt (exemple - à remplacer par vos données)
    const pointsInteret = [
        {% for point in points %}
        {
            id: {{ point.id }},
            title: \"{{ point.titre }}\",
            description: \"{{ point.description|u.truncate(100, '...') }}\",
            coords: [34.1 + Math.random() * 0.3, 9.1 + Math.random() * 0.3], // Coordonnées aléatoires pour l'exemple
            image: \"{% if point.image %}{{ asset('images/' ~ point.image) }}{% endif %}\"
        },
        {% endfor %}
    ];
    
    // Initialisation de la carte
    const map = L.map('parcours-map').setView([34.2, 9.2], 12);
    
    // Ajout des tuiles OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href=\"https://www.openstreetmap.org/copyright\">OpenStreetMap</a>'
    }).addTo(map);
    
    // Tracé du parcours
    const parcoursLine = L.polyline(parcoursCoords, {
        color: '#198754',
        weight: 6,
        opacity: 0.8,
        dashArray: '10, 10'
    }).addTo(map);
    
    // Ajustement de la vue pour voir tout le parcours
    map.fitBounds(parcoursLine.getBounds(), { padding: [50, 50] });
    
    // Ajout des marqueurs pour les points d'intérêt
    const markers = {};
    pointsInteret.forEach(point => {
        const marker = L.marker(point.coords, {
            icon: L.divIcon({
                className: 'custom-marker',
                iconSize: [24, 24]
            })
        }).addTo(map);
        
        let popupContent = `<h3>\${point.title}</h3>`;
        if (point.description) popupContent += `<p>\${point.description}</p>`;
        if (point.image) popupContent += `<img src=\"\${point.image}\" style=\"max-width:100%;max-height:150px;border-radius:4px;margin-top:10px;\">`;
        
        marker.bindPopup(popupContent);
        markers[point.id] = marker;
    });
    
    // Bouton \"Zoom sur le parcours\"
    document.getElementById('zoom-to-trail').addEventListener('click', function() {
        map.fitBounds(parcoursLine.getBounds(), { padding: [50, 50] });
    });
    
    // Bouton \"Ma position\"
    document.getElementById('locate-me').addEventListener('click', function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                const { latitude, longitude } = position.coords;
                map.setView([latitude, longitude], 15);
                L.marker([latitude, longitude], {
                    icon: L.divIcon({
                        className: 'current-location-marker',
                        html: '<i class=\"fas fa-circle\" style=\"color:#dc3545;font-size:24px;\"></i>',
                        iconSize: [24, 24]
                    })
                }).addTo(map).bindPopup(\"Votre position actuelle\").openPopup();
            });
        } else {
            alert(\"La géolocalisation n'est pas supportée par votre navigateur.\");
        }
    });
    
    // Boutons \"Voir sur la carte\" dans les cartes de points
    document.querySelectorAll('.zoom-to-point').forEach(button => {
        button.addEventListener('click', function() {
            const pointId = parseInt(this.dataset.pointId);
            const marker = markers[pointId];
            if (marker) {
                map.setView(marker.getLatLng(), 15);
                marker.openPopup();
            }
        });
    });
});
</script>
{% endblock %}", "parcours/show.html.twig", "/home/salma/ramsar-symfony/templates/parcours/show.html.twig");
    }
}
