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

/* navigation/item_unhide_dialog.twig */
class __TwigTemplate_6ed152166e1f23e4bb1d4fe2dba964590edb305a8f6b1fa60319208b58530ddc extends Template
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
        yield "<form class=\"ajax\" action=\"";
        yield nexadb\Url::getFromRoute("/navigation");
        yield "\" method=\"post\">
  <fieldset class=\"pma-fieldset\">
    ";
        // line 3
        yield nexadb\Url::getHiddenInputs(($context["database"] ?? null), ($context["table"] ?? null));
        yield "

    ";
        // line 5
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["types"] ?? null));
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
        foreach ($context['_seq'] as $context["type"] => $context["label"]) {
            // line 6
            yield "      ";
            if (((Twig\Extension\CoreExtension::testEmpty(($context["item_type"] ?? null)) || (($context["item_type"] ?? null) == $context["type"])) && is_iterable((($__internal_compile_0 = ($context["hidden"] ?? null)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0[$context["type"]] ?? null) : null)))) {
                // line 7
                yield "        ";
                yield (( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 7)) ? ("<br>") : (""));
                yield "
        <strong>";
                // line 8
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["label"], "html", null, true);
                yield "</strong>
        <table class=\"table w-100\">
          <tbody>
            ";
                // line 11
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((($__internal_compile_1 = ($context["hidden"] ?? null)) && is_array($__internal_compile_1) || $__internal_compile_1 instanceof ArrayAccess ? ($__internal_compile_1[$context["type"]] ?? null) : null));
                foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                    // line 12
                    yield "              <tr>
                <td>";
                    // line 13
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["item"], "html", null, true);
                    yield "</td>
                <td class=\"text-end\">
                  <a class=\"unhideNavItem ajax\" href=\"";
                    // line 15
                    yield nexadb\Url::getFromRoute("/navigation");
                    yield "\" data-post=\"";
                    yield nexadb\Url::getCommon(["unhideNavItem" => true, "itemType" =>                     // line 17
$context["type"], "itemName" =>                     // line 18
$context["item"], "dbName" =>                     // line 19
($context["database"] ?? null)], "", false);
                    // line 20
                    yield "\">";
                    yield nexadb\Html\Generator::getIcon("show", _gettext("Unhide"));
                    yield "</a>
                </td>
              </tr>
            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 24
                yield "          </tbody>
        </table>
      ";
            }
            // line 27
            yield "    ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['length'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['type'], $context['label'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 28
        yield "  </fieldset>
</form>
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "navigation/item_unhide_dialog.twig";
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
        return array (  129 => 28,  115 => 27,  110 => 24,  99 => 20,  97 => 19,  96 => 18,  95 => 17,  92 => 15,  87 => 13,  84 => 12,  80 => 11,  74 => 8,  69 => 7,  66 => 6,  49 => 5,  44 => 3,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "navigation/item_unhide_dialog.twig", "C:\\xampp\\nexadb\\templates\\navigation\\item_unhide_dialog.twig");
    }
}
