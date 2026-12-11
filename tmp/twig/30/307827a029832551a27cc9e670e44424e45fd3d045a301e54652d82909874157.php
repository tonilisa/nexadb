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

/* home/git_info.twig */
class __TwigTemplate_439097ec017ba6ce0b45b2c994d94e4aa595d63c7825f283ae060ae430306346 extends Template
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
        yield "<li id=\"li_pma_version_git\" class=\"list-group-item\">
  ";
yield _gettext("Git revision:");
        // line 3
        yield "
  ";
        // line 4
        if (($context["is_remote_commit"] ?? null)) {
            // line 5
            yield "    <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(PhpMyAdmin\Core::linkURL(Twig\Extension\CoreExtension::sprintf("https://github.com/phpmyadmin/phpmyadmin/commit/%s", $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["hash"] ?? null)))), "html", null, true);
            yield "\" rel=\"noopener noreferrer\" target=\"_blank\">
      <strong title=\"";
            // line 6
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["message"] ?? null), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), ($context["hash"] ?? null), 0, 7), "html", null, true);
            yield "</strong>
    </a>
  ";
        } else {
            // line 9
            yield "    <strong title=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["message"] ?? null), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), ($context["hash"] ?? null), 0, 7), "html", null, true);
            yield "</strong>
  ";
        }
        // line 11
        yield "
  ";
        // line 12
        if ((($context["branch"] ?? null) === false)) {
            // line 13
            yield "    (";
yield _gettext("no branch");
            yield ")
  ";
        } elseif (        // line 14
($context["is_remote_branch"] ?? null)) {
            // line 15
            yield "    ";
            yield Twig\Extension\CoreExtension::sprintf(_gettext("from %s branch"), Twig\Extension\CoreExtension::sprintf("<a href=\"%s\" rel=\"noopener noreferrer\" target=\"_blank\">%s</a>", PhpMyAdmin\Core::linkURL(Twig\Extension\CoreExtension::sprintf("https://github.com/phpmyadmin/phpmyadmin/tree/%s", $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(            // line 17
($context["branch"] ?? null)))), $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(            // line 18
($context["branch"] ?? null))));
            // line 20
            yield ",<br>
  ";
        } else {
            // line 22
            yield "    ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::sprintf(_gettext("from %s branch"), ($context["branch"] ?? null)), "html", null, true);
            yield ",<br>
  ";
        }
        // line 24
        yield "
  ";
        // line 25
        yield Twig\Extension\CoreExtension::sprintf(_gettext("committed on %s by %s"), CoreExtension::getAttribute($this->env, $this->source,         // line 26
($context["committer"] ?? null), "date", [], "any", false, false, false, 26), Twig\Extension\CoreExtension::sprintf("<a href=\"mailto:%s\">%s</a>", $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source,         // line 27
($context["committer"] ?? null), "email", [], "any", false, false, false, 27)), $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["committer"] ?? null), "name", [], "any", false, false, false, 27))));
        // line 30
        if ( !(($context["committer"] ?? null) === ($context["author"] ?? null))) {
            // line 31
            yield ",<br>
    ";
            // line 32
            yield Twig\Extension\CoreExtension::sprintf(_gettext("authored on %s by %s"), CoreExtension::getAttribute($this->env, $this->source,             // line 33
($context["author"] ?? null), "date", [], "any", false, false, false, 33), Twig\Extension\CoreExtension::sprintf("<a href=\"mailto:%s\">%s</a>", $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source,             // line 34
($context["author"] ?? null), "email", [], "any", false, false, false, 34)), $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["author"] ?? null), "name", [], "any", false, false, false, 34))));
            // line 35
            yield "
  ";
        }
        // line 37
        yield "</li>
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "home/git_info.twig";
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
        return array (  115 => 37,  111 => 35,  109 => 34,  108 => 33,  107 => 32,  104 => 31,  102 => 30,  100 => 27,  99 => 26,  98 => 25,  95 => 24,  89 => 22,  85 => 20,  83 => 18,  82 => 17,  80 => 15,  78 => 14,  73 => 13,  71 => 12,  68 => 11,  60 => 9,  52 => 6,  47 => 5,  45 => 4,  42 => 3,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "home/git_info.twig", "C:\\xampp\\phpMyAdmin\\templates\\home\\git_info.twig");
    }
}
