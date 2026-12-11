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

/* table/tracking/report_table.twig */
class __TwigTemplate_9423d961ca268e8424cf89ed27cc580d4b377faac80b075b1dafc5753cab6333 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        yield "<table id=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["table_id"] ?? null), "html", null, true);
        yield "\" class=\"table table-striped table-hover\">
    <thead>
        <tr>
            <th>";
yield _pgettext("Number", "#");
        // line 4
        yield "</th>
            <th>";
yield _gettext("Date");
        // line 5
        yield "</th>
            <th>";
yield _gettext("Username");
        // line 6
        yield "</th>
            <th>";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["header_message"] ?? null), "html", null, true);
        yield "</th>
            <th>";
yield _gettext("Action");
        // line 8
        yield "</th>
        </tr>
    </thead>
    <tbody>
        ";
        // line 12
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["entries"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["entry"]) {
            // line 13
            yield "            <tr class=\"noclick\">
                <td class=\"text-end\"><small>";
            // line 14
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "line_number", [], "any", false, false, false, 14), "html", null, true);
            yield "</small></td>
                <td><small>";
            // line 15
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "date", [], "any", false, false, false, 15), "html", null, true);
            yield "</small></td>
                <td><small>";
            // line 16
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "username", [], "any", false, false, false, 16), "html", null, true);
            yield "</small></td>
                <td>";
            // line 17
            yield CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "formated_statement", [], "any", false, false, false, 17);
            yield "</td>
                <td class=\"text-nowrap\">
                    <a class=\"delete_entry_anchor ajax\" href=\"";
            // line 19
            yield PhpMyAdmin\Url::getFromRoute("/table/tracking");
            yield "\" data-post=\"";
            // line 20
            yield CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "url_params", [], "any", false, false, false, 20);
            yield "\">
                        ";
            // line 21
            yield ($context["drop_image_or_text"] ?? null);
            yield "
                    </a>
                </td>
            </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['entry'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 26
        yield "    </tbody>
</table>
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "table/tracking/report_table.twig";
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
        return array (  110 => 26,  99 => 21,  95 => 20,  92 => 19,  87 => 17,  83 => 16,  79 => 15,  75 => 14,  72 => 13,  68 => 12,  62 => 8,  57 => 7,  54 => 6,  50 => 5,  46 => 4,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "table/tracking/report_table.twig", "C:\\xampp\\phpMyAdmin\\templates\\table\\tracking\\report_table.twig");
    }
}
