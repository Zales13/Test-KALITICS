<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* app/Clocking/create.html.twig */
class __TwigTemplate_9794f544d3fa8c10c977d1df12e9d329 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "app/Clocking/create.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "app/Clocking/create.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "app/Clocking/create.html.twig", 1);
        $this->parent->display($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 4
        echo "    <h1>Créer un ou plusieurs pointages</h1>

    <div id=\"clocking-app\"></div>

    <script type=\"application/json\" id=\"clocking-users-data\">";
        // line 8
        echo json_encode(twig_array_map($this->env, (isset($context["users"]) || array_key_exists("users", $context) ? $context["users"] : (function () { throw new RuntimeError('Variable "users" does not exist.', 8, $this->source); })()), function ($__u__) use ($context, $macros) { $context["u"] = $__u__; return ["id" => twig_get_attribute($this->env, $this->source, (isset($context["u"]) || array_key_exists("u", $context) ? $context["u"] : (function () { throw new RuntimeError('Variable "u" does not exist.', 8, $this->source); })()), "id", [], "any", false, false, false, 8), "label" => ((twig_get_attribute($this->env, $this->source, (isset($context["u"]) || array_key_exists("u", $context) ? $context["u"] : (function () { throw new RuntimeError('Variable "u" does not exist.', 8, $this->source); })()), "lastName", [], "any", false, false, false, 8) . " ") . twig_get_attribute($this->env, $this->source, (isset($context["u"]) || array_key_exists("u", $context) ? $context["u"] : (function () { throw new RuntimeError('Variable "u" does not exist.', 8, $this->source); })()), "firstName", [], "any", false, false, false, 8))]; }));
        echo "</script>
    <script type=\"application/json\" id=\"clocking-projects-data\">";
        // line 9
        echo json_encode(twig_array_map($this->env, (isset($context["projects"]) || array_key_exists("projects", $context) ? $context["projects"] : (function () { throw new RuntimeError('Variable "projects" does not exist.', 9, $this->source); })()), function ($__p__) use ($context, $macros) { $context["p"] = $__p__; return ["id" => twig_get_attribute($this->env, $this->source, (isset($context["p"]) || array_key_exists("p", $context) ? $context["p"] : (function () { throw new RuntimeError('Variable "p" does not exist.', 9, $this->source); })()), "id", [], "any", false, false, false, 9), "label" => twig_get_attribute($this->env, $this->source, (isset($context["p"]) || array_key_exists("p", $context) ? $context["p"] : (function () { throw new RuntimeError('Variable "p" does not exist.', 9, $this->source); })()), "name", [], "any", false, false, false, 9)]; }));
        echo "</script>

";
        // line 11
        $this->displayBlock('javascripts', $context, $blocks);
        // line 13
        echo "
    <script src=\"https://unpkg.com/vue@3/dist/vue.global.prod.js\"></script>
    ";
        // line 173
        echo "
    <script>
        const users = JSON.parse(document.getElementById('clocking-users-data').textContent);
        const projects = JSON.parse(document.getElementById('clocking-projects-data').textContent);

        const { createApp, ref, reactive } = Vue;

        createApp({
            setup() {
                const date = ref('');
                const selectedUserIds = ref([]);
                const lines = reactive([
                    { projectId: '', duration: 1 },
                ]);
                const errors = ref([]);
                const successMessage = ref('');
                const submitting = ref(false);

                function addLine() {
                    lines.push({ projectId: '', duration: 1 });
                }

                function buildSuccessMessage(created, updated) {
                    const parts = [];
                    if (created > 0) {
                        parts.push(created + ' pointage(s) créé(s)');
                    }
                    if (updated > 0) {
                        parts.push(updated + ' pointage(s) complété(s) avec de nouvelles lignes');
                    }
                    return parts.join(' et ') + '.';
                }

                function removeLine(index) {
                    if (lines.length > 1) {
                        lines.splice(index, 1);
                    }
                }

                function toggleUser(userId) {
                    const index = selectedUserIds.value.indexOf(userId);
                    if (index === -1) {
                        selectedUserIds.value.push(userId);
                    } else {
                        selectedUserIds.value.splice(index, 1);
                    }
                }

                async function submitForm() {
                    errors.value = [];
                    successMessage.value = '';
                    submitting.value = true;

                    const payload = {
                        date: date.value,
                        userIds: selectedUserIds.value,
                        lines: lines.map(line => ({
                            projectId: line.projectId,
                            duration: line.duration,
                        })),
                    };

                    try {
                        const response = await fetch('/clockings/api', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(payload),
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            errors.value = data.errors || ['Une erreur est survenue.'];
                            return;
                        }

                        successMessage.value = buildSuccessMessage(data.created, data.updated);
                        date.value = '';
                        selectedUserIds.value = [];
                        lines.splice(0, lines.length, { projectId: '', duration: 1 });
                    } catch (e) {
                        errors.value = ['Erreur réseau : impossible de contacter le serveur.'];
                    } finally {
                        submitting.value = false;
                    }
                }

                return {
                    users,
                    projects,
                    date,
                    selectedUserIds,
                    lines,
                    errors,
                    successMessage,
                    submitting,
                    addLine,
                    removeLine,
                    toggleUser,
                    submitForm,
                };
            },
            template: `
                <div>

                    <div v-if=\"errors.length\" style=\"color:red;\">
                        <ul>
                            <li v-for=\"error in errors\">{{ error }}</li>
                        </ul>
                    </div>
                    <div v-if=\"successMessage\" style=\"color:green;\">
                        {{ successMessage }}
                    </div>

                    <form @submit.prevent=\"submitForm\">
                        <fieldset>
                            <legend>Date</legend>
                            <input type=\"date\" v-model=\"date\" required />
                        </fieldset>

                        <fieldset>
                            <legend>Collaborateur(s)</legend>
                            <label v-for=\"user in users\" :key=\"user.id\" style=\"display:block;\">
                                <input
                                    type=\"checkbox\"
                                    :value=\"user.id\"
                                    :checked=\"selectedUserIds.includes(user.id)\"
                                    @change=\"toggleUser(user.id)\"
                                />
                                {{ user.label }}
                            </label>
                        </fieldset>

                        <fieldset>
                            <legend>Chantiers / durées</legend>
                            <div v-for=\"(line, index) in lines\" :key=\"index\" style=\"margin-bottom:8px;\">
                                <select v-model=\"line.projectId\" required>
                                    <option value=\"\" disabled>Choisir un chantier</option>
                                    <option v-for=\"project in projects\" :key=\"project.id\" :value=\"project.id\">
                                        {{ project.label }}
                                    </option>
                                </select>
                                <input type=\"number\" min=\"1\" max=\"10\" v-model.number=\"line.duration\" required />
                                <button type=\"button\" @click=\"removeLine(index)\" :disabled=\"lines.length <= 1\">
                                    Supprimer la ligne
                                </button>
                            </div>
                            <button type=\"button\" @click=\"addLine\">+ Ajouter un chantier</button>
                        </fieldset>

                        <button type=\"submit\" :disabled=\"submitting\">
                            {{ submitting ? \"Création en cours...\" : \"Créer le(s) pointage(s)\" }}
                        </button>
                    </form>
                </div>
            `,
        }).mount('#clocking-app');
    </script>
    ";
        echo "
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 11
    public function block_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        echo "    
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "app/Clocking/create.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  260 => 11,  90 => 173,  86 => 13,  84 => 11,  79 => 9,  75 => 8,  69 => 4,  59 => 3,  36 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.html.twig' %}

{% block body %}
    <h1>Créer un ou plusieurs pointages</h1>

    <div id=\"clocking-app\"></div>

    <script type=\"application/json\" id=\"clocking-users-data\">{{ users|map(u => {id: u.id, label: u.lastName ~ ' ' ~ u.firstName})|json_encode|raw }}</script>
    <script type=\"application/json\" id=\"clocking-projects-data\">{{ projects|map(p => {id: p.id, label: p.name})|json_encode|raw }}</script>

{% block javascripts %}    
{% endblock %}

    <script src=\"https://unpkg.com/vue@3/dist/vue.global.prod.js\"></script>
    {% verbatim %}
    <script>
        const users = JSON.parse(document.getElementById('clocking-users-data').textContent);
        const projects = JSON.parse(document.getElementById('clocking-projects-data').textContent);

        const { createApp, ref, reactive } = Vue;

        createApp({
            setup() {
                const date = ref('');
                const selectedUserIds = ref([]);
                const lines = reactive([
                    { projectId: '', duration: 1 },
                ]);
                const errors = ref([]);
                const successMessage = ref('');
                const submitting = ref(false);

                function addLine() {
                    lines.push({ projectId: '', duration: 1 });
                }

                function buildSuccessMessage(created, updated) {
                    const parts = [];
                    if (created > 0) {
                        parts.push(created + ' pointage(s) créé(s)');
                    }
                    if (updated > 0) {
                        parts.push(updated + ' pointage(s) complété(s) avec de nouvelles lignes');
                    }
                    return parts.join(' et ') + '.';
                }

                function removeLine(index) {
                    if (lines.length > 1) {
                        lines.splice(index, 1);
                    }
                }

                function toggleUser(userId) {
                    const index = selectedUserIds.value.indexOf(userId);
                    if (index === -1) {
                        selectedUserIds.value.push(userId);
                    } else {
                        selectedUserIds.value.splice(index, 1);
                    }
                }

                async function submitForm() {
                    errors.value = [];
                    successMessage.value = '';
                    submitting.value = true;

                    const payload = {
                        date: date.value,
                        userIds: selectedUserIds.value,
                        lines: lines.map(line => ({
                            projectId: line.projectId,
                            duration: line.duration,
                        })),
                    };

                    try {
                        const response = await fetch('/clockings/api', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(payload),
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            errors.value = data.errors || ['Une erreur est survenue.'];
                            return;
                        }

                        successMessage.value = buildSuccessMessage(data.created, data.updated);
                        date.value = '';
                        selectedUserIds.value = [];
                        lines.splice(0, lines.length, { projectId: '', duration: 1 });
                    } catch (e) {
                        errors.value = ['Erreur réseau : impossible de contacter le serveur.'];
                    } finally {
                        submitting.value = false;
                    }
                }

                return {
                    users,
                    projects,
                    date,
                    selectedUserIds,
                    lines,
                    errors,
                    successMessage,
                    submitting,
                    addLine,
                    removeLine,
                    toggleUser,
                    submitForm,
                };
            },
            template: `
                <div>

                    <div v-if=\"errors.length\" style=\"color:red;\">
                        <ul>
                            <li v-for=\"error in errors\">{{ error }}</li>
                        </ul>
                    </div>
                    <div v-if=\"successMessage\" style=\"color:green;\">
                        {{ successMessage }}
                    </div>

                    <form @submit.prevent=\"submitForm\">
                        <fieldset>
                            <legend>Date</legend>
                            <input type=\"date\" v-model=\"date\" required />
                        </fieldset>

                        <fieldset>
                            <legend>Collaborateur(s)</legend>
                            <label v-for=\"user in users\" :key=\"user.id\" style=\"display:block;\">
                                <input
                                    type=\"checkbox\"
                                    :value=\"user.id\"
                                    :checked=\"selectedUserIds.includes(user.id)\"
                                    @change=\"toggleUser(user.id)\"
                                />
                                {{ user.label }}
                            </label>
                        </fieldset>

                        <fieldset>
                            <legend>Chantiers / durées</legend>
                            <div v-for=\"(line, index) in lines\" :key=\"index\" style=\"margin-bottom:8px;\">
                                <select v-model=\"line.projectId\" required>
                                    <option value=\"\" disabled>Choisir un chantier</option>
                                    <option v-for=\"project in projects\" :key=\"project.id\" :value=\"project.id\">
                                        {{ project.label }}
                                    </option>
                                </select>
                                <input type=\"number\" min=\"1\" max=\"10\" v-model.number=\"line.duration\" required />
                                <button type=\"button\" @click=\"removeLine(index)\" :disabled=\"lines.length <= 1\">
                                    Supprimer la ligne
                                </button>
                            </div>
                            <button type=\"button\" @click=\"addLine\">+ Ajouter un chantier</button>
                        </fieldset>

                        <button type=\"submit\" :disabled=\"submitting\">
                            {{ submitting ? \"Création en cours...\" : \"Créer le(s) pointage(s)\" }}
                        </button>
                    </form>
                </div>
            `,
        }).mount('#clocking-app');
    </script>
    {% endverbatim %}
{% endblock %}
", "app/Clocking/create.html.twig", "C:\\Users\\dx-is\\Desktop\\test-fullstack-main\\templates\\app\\Clocking\\create.html.twig");
    }
}
