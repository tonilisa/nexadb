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

/* home/index.twig */
class __TwigTemplate_d188e5f7d647bc2105a2b22c5d740272c6244a0794addf1e2ad61982a02bc567 extends Template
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
        if (($context["is_git_revision"] ?? null)) {
            // line 2
            yield "  <div id=\"is_git_revision\"></div>
";
        }
        // line 4
        yield "
";
        // line 5
        yield ($context["message"] ?? null);
        yield "

";
        // line 7
        yield ($context["partial_logout"] ?? null);
        yield "

<div id=\"maincontainer\">
  ";
        // line 10
        yield ($context["sync_favorite_tables"] ?? null);
        yield "
  <div class=\"container-fluid\">
    <div class=\"row mb-3\">
      <div class=\"col-lg-7 col-12\">
        ";
        // line 14
        if (($context["has_server"] ?? null)) {
            // line 15
            yield "          ";
            if (($context["is_demo"] ?? null)) {
                // line 16
                yield "            <div class=\"card mt-4\">
              <div class=\"card-header p-0\">
                <button class=\"accordion-button collapsed\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#homeDemoCardContent\" aria-expanded=\"false\" aria-controls=\"homeDemoCardContent\">
                  <svg class=\"home-card-icon\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.7\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\">
                    <rect x=\"3.5\" y=\"4\" width=\"17\" height=\"7\" rx=\"2\"/>
                    <rect x=\"3.5\" y=\"13\" width=\"17\" height=\"7\" rx=\"2\"/>
                    <path d=\"M7 7.5h.01M10 7.5h7M7 16.5h.01M10 16.5h7\"/>
                  </svg>
                  <span>";
yield _gettext("nexadb Demo Server");
                // line 24
                yield "</span>
                </button>
              </div>
              <div class=\"card-body collapse\" id=\"homeDemoCardContent\">
                ";
                // line 28
                $___internal_parse_0_ = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    // line 29
                    yield "                  ";
yield _gettext("You are using the demo server. You can do anything here, but please do not change root, debian-sys-maint and pma users. More information is available at %s.");
                    // line 32
                    yield "                ";
                    return; yield '';
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
                // line 28
                yield Twig\Extension\CoreExtension::sprintf($___internal_parse_0_, "<a href=\"url.php?url=https://demo.nexadb.net/\" target=\"_blank\" rel=\"noopener noreferrer\">demo.nexadb.net</a>");
                // line 33
                yield "              </div>
            </div>
          ";
            }
            // line 36
            yield "
            <div class=\"card mt-4\">
              <div class=\"card-header p-0\">
                <button class=\"accordion-button collapsed\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#homeGeneralSettingsContent\" aria-expanded=\"false\" aria-controls=\"homeGeneralSettingsContent\">
                  <svg class=\"home-card-icon\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.7\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\">
                    <path d=\"M4 6h9M17 6h3M4 12h3M11 12h9M4 18h11M19 18h1\"/>
                    <circle cx=\"15\" cy=\"6\" r=\"2\"/>
                    <circle cx=\"9\" cy=\"12\" r=\"2\"/>
                    <circle cx=\"17\" cy=\"18\" r=\"2\"/>
                  </svg>
                  <span>";
yield _gettext("General settings");
            // line 46
            yield "</span>
                </button>
              </div>
              <ul class=\"list-group list-group-flush collapse\" id=\"homeGeneralSettingsContent\">
                ";
            // line 50
            if (($context["has_server_selection"] ?? null)) {
                // line 51
                yield "                  <li id=\"li_select_server\" class=\"list-group-item\">
                    ";
                // line 52
                yield nexadb\Html\Generator::getImage("s_host");
                yield "
                    ";
                // line 53
                yield ($context["server_selection"] ?? null);
                yield "
                  </li>
                ";
            }
            // line 56
            yield "
                ";
            // line 57
            if ((($context["server"] ?? null) > 0)) {
                // line 58
                yield "                  ";
                if (($context["has_change_password_link"] ?? null)) {
                    // line 59
                    yield "                    <li id=\"li_change_password\" class=\"list-group-item\">
                      <a href=\"";
                    // line 60
                    yield nexadb\Url::getFromRoute("/user-password");
                    yield "\" id=\"change_password_anchor\" class=\"ajax\">
                        ";
                    // line 61
                    yield nexadb\Html\Generator::getIcon("s_passwd", _gettext("Change password"), true);
                    yield "
                      </a>
                    </li>
                  ";
                }
                // line 65
                yield "
                  <li id=\"li_select_mysql_collation\" class=\"list-group-item\">
                    <form method=\"post\" action=\"";
                // line 67
                yield nexadb\Url::getFromRoute("/collation-connection");
                yield "\" class=\"row row-cols-lg-auto align-items-center disableAjax\">
                      ";
                // line 68
                yield nexadb\Url::getHiddenInputs(null, null, 4, "collation_connection");
                yield "
                      <div class=\"col-12\">
                        <label for=\"collationConnectionSelect\" class=\"col-form-label\">
                          ";
                // line 71
                yield nexadb\Html\Generator::getImage("s_asci");
                yield "
                          ";
yield _gettext("Server connection collation:");
                // line 73
                yield "                          ";
                yield nexadb\Html\MySQLDocumentation::show("charset-connection");
                yield "
                        </label>
                      </div>
                      ";
                // line 76
                if ( !Twig\Extension\CoreExtension::testEmpty(($context["charsets"] ?? null))) {
                    // line 77
                    yield "                      <div class=\"col-12\">
                        <select lang=\"en\" dir=\"ltr\" name=\"collation_connection\" id=\"collationConnectionSelect\" class=\"form-select autosubmit\">
                          <option value=\"\">";
yield _gettext("Collation");
                    // line 79
                    yield "</option>
                          <option value=\"\"></option>
                          ";
                    // line 81
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(($context["charsets"] ?? null));
                    foreach ($context['_seq'] as $context["_key"] => $context["charset"]) {
                        // line 82
                        yield "                            <optgroup label=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["charset"], "name", [], "any", false, false, false, 82), "html", null, true);
                        yield "\" title=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["charset"], "description", [], "any", false, false, false, 82), "html", null, true);
                        yield "\">
                              ";
                        // line 83
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["charset"], "collations", [], "any", false, false, false, 83));
                        foreach ($context['_seq'] as $context["_key"] => $context["collation"]) {
                            // line 84
                            yield "                                <option value=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["collation"], "name", [], "any", false, false, false, 84), "html", null, true);
                            yield "\" title=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["collation"], "description", [], "any", false, false, false, 84), "html", null, true);
                            yield "\"";
                            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["collation"], "is_selected", [], "any", false, false, false, 84)) ? (" selected") : (""));
                            yield ">";
                            // line 85
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["collation"], "name", [], "any", false, false, false, 85), "html", null, true);
                            // line 86
                            yield "</option>
                              ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['collation'], $context['_parent'], $context['loop']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 88
                        yield "                            </optgroup>
                          ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_iterated'], $context['_key'], $context['charset'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 90
                    yield "                        </select>
                      </div>
                      ";
                }
                // line 93
                yield "                    </form>
                  </li>

                  <li id=\"li_user_preferences\" class=\"list-group-item\">
                    <a href=\"";
                // line 97
                yield nexadb\Url::getFromRoute("/preferences/manage");
                yield "\">
                      ";
                // line 98
                yield nexadb\Html\Generator::getIcon("b_tblops", _gettext("More settings"), true);
                yield "
                    </a>
                  </li>
                ";
            }
            // line 102
            yield "              </ul>
            </div>
          ";
        }
        // line 105
        yield "
            ";
        // line 106
        if (( !Twig\Extension\CoreExtension::testEmpty(($context["available_languages"] ?? null)) || ($context["has_theme_manager"] ?? null))) {
            // line 107
            yield "            <div class=\"card mt-4\">
              <div class=\"card-header p-0\">
                <button class=\"accordion-button collapsed\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#homeAppearanceSettingsContent\" aria-expanded=\"false\" aria-controls=\"homeAppearanceSettingsContent\">
                  <svg class=\"home-card-icon\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.7\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\">
                    <rect x=\"3.5\" y=\"4\" width=\"17\" height=\"13\" rx=\"2\"/>
                    <path d=\"M8 21h8M12 17v4M7.5 8h9M7.5 11h5\"/>
                  </svg>
                  <span>";
yield _gettext("Appearance settings");
            // line 114
            yield "</span>
                </button>
              </div>
              <ul class=\"list-group list-group-flush collapse\" id=\"homeAppearanceSettingsContent\">
                ";
            // line 118
            if ( !Twig\Extension\CoreExtension::testEmpty(($context["available_languages"] ?? null))) {
                // line 119
                yield "                  <li id=\"li_select_lang\" class=\"list-group-item\">
                    <form method=\"get\" action=\"";
                // line 120
                yield nexadb\Url::getFromRoute("/");
                yield "\" class=\"row row-cols-lg-auto align-items-center disableAjax\">
                      ";
                // line 121
                yield nexadb\Url::getHiddenInputs(["db" => ($context["db"] ?? null), "table" => ($context["table"] ?? null)]);
                yield "
                      <div class=\"col-12\">
                        <label for=\"languageSelect\" class=\"col-form-label text-nowrap\">
                          ";
                // line 124
                yield nexadb\Html\Generator::getImage("s_lang");
                yield "
                          ";
yield _gettext("Language");
                // line 126
                yield "                          ";
                if ((_gettext("Language") != "Language")) {
                    // line 127
                    yield "                                                        <i lang=\"en\" dir=\"ltr\">(Language)</i>
                          ";
                }
                // line 131
                yield "                          ";
                yield nexadb\Html\MySQLDocumentation::showDocumentation("faq", "faq7-2");
                yield "
                        </label>
                      </div>
                      <div class=\"col-12\">
                        <select name=\"lang\" class=\"form-select autosubmit w-auto\" lang=\"en\" dir=\"ltr\" id=\"languageSelect\">
                          ";
                // line 136
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["available_languages"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["language"]) {
                    // line 137
                    yield "                            <option value=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::lower($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["language"], "getCode", [], "method", false, false, false, 137)), "html", null, true);
                    yield "\"";
                    yield ((CoreExtension::getAttribute($this->env, $this->source, $context["language"], "isActive", [], "method", false, false, false, 137)) ? (" selected") : (""));
                    yield ">";
                    // line 138
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "getName", [], "method", false, false, false, 138);
                    // line 139
                    yield "</option>
                          ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['language'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 141
                yield "                        </select>
                      </div>
                    </form>
                  </li>
                ";
            }
            // line 146
            yield "
                ";
            // line 147
            if (($context["has_theme_manager"] ?? null)) {
                // line 148
                yield "                  <li id=\"li_select_theme\" class=\"list-group-item\">
                    <form method=\"post\" action=\"";
                // line 149
                yield nexadb\Url::getFromRoute("/themes/set");
                yield "\" class=\"row row-cols-lg-auto align-items-center disableAjax\">
                      ";
                // line 150
                yield nexadb\Url::getHiddenInputs();
                yield "
                      <div class=\"col-12\">
                        <label for=\"themeSelect\" class=\"col-form-label\">
                          ";
                // line 153
                yield nexadb\Html\Generator::getIcon("s_theme", _gettext("Theme"));
                yield "
                        </label>
                      </div>
                      <div class=\"col-12\">
                        <div class=\"input-group\">
                          <select name=\"set_theme\" class=\"form-select autosubmit\" lang=\"en\" dir=\"ltr\" id=\"themeSelect\">
                            ";
                // line 159
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["themes"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["theme"]) {
                    // line 160
                    yield "                              <option value=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["theme"], "id", [], "any", false, false, false, 160), "html", null, true);
                    yield "\"";
                    yield ((CoreExtension::getAttribute($this->env, $this->source, $context["theme"], "is_active", [], "any", false, false, false, 160)) ? (" selected") : (""));
                    yield ">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["theme"], "name", [], "any", false, false, false, 160), "html", null, true);
                    yield "</option>
                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['theme'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 162
                yield "                          </select>
                          <button type=\"button\" class=\"btn btn-outline-secondary\" data-bs-toggle=\"modal\" data-bs-target=\"#themesModal\">
                            ";
yield _pgettext("View all themes", "View all");
                // line 165
                yield "                          </button>
                        </div>
                      </div>
                    </form>
                  </li>
                ";
            }
            // line 171
            yield "              </ul>
            </div>
            ";
        }
        // line 174
        yield "          </div>

      <div class=\"col-lg-5 col-12\">
        ";
        // line 177
        if ( !Twig\Extension\CoreExtension::testEmpty(($context["database_server"] ?? null))) {
            // line 178
            yield "          <div class=\"card mt-4\">
            <div class=\"card-header p-0\">
              <button class=\"accordion-button collapsed\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#homeDatabaseServerContent\" aria-expanded=\"false\" aria-controls=\"homeDatabaseServerContent\">
                <svg class=\"home-card-icon\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.7\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\">
                  <ellipse cx=\"12\" cy=\"5\" rx=\"8\" ry=\"3\"/>
                  <path d=\"M4 5v14c0 1.66 3.58 3 8 3s8-1.34 8-3V5M4 12c0 1.66 3.58 3 8 3s8-1.34 8-3\"/>
                </svg>
                <span>";
yield _gettext("Database server");
            // line 185
            yield "</span>
              </button>
            </div>
            <ul class=\"list-group list-group-flush collapse\" id=\"homeDatabaseServerContent\">
              <li class=\"list-group-item\">
                ";
yield _gettext("Server:");
            // line 191
            yield "                ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["database_server"] ?? null), "host", [], "any", false, false, false, 191), "html", null, true);
            yield "
              </li>
              <li class=\"list-group-item\">
                ";
yield _gettext("Server type:");
            // line 195
            yield "                ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["database_server"] ?? null), "type", [], "any", false, false, false, 195), "html", null, true);
            yield "
              </li>
              <li class=\"list-group-item\">
                ";
yield _gettext("Server connection:");
            // line 199
            yield "                ";
            yield CoreExtension::getAttribute($this->env, $this->source, ($context["database_server"] ?? null), "connection", [], "any", false, false, false, 199);
            yield "
              </li>
              <li class=\"list-group-item\">
                ";
yield _gettext("Server version:");
            // line 203
            yield "                ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["database_server"] ?? null), "version", [], "any", false, false, false, 203), "html", null, true);
            yield "
              </li>
              <li class=\"list-group-item\">
                ";
yield _gettext("Protocol version:");
            // line 207
            yield "                ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["database_server"] ?? null), "protocol", [], "any", false, false, false, 207), "html", null, true);
            yield "
              </li>
              <li class=\"list-group-item\">
                ";
yield _gettext("User:");
            // line 211
            yield "                ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["database_server"] ?? null), "user", [], "any", false, false, false, 211), "html", null, true);
            yield "
              </li>
              <li class=\"list-group-item\">
                ";
yield _gettext("Server charset:");
            // line 215
            yield "                <span lang=\"en\" dir=\"ltr\">
                  ";
            // line 216
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["database_server"] ?? null), "charset", [], "any", false, false, false, 216), "html", null, true);
            yield "
                </span>
              </li>
            </ul>
          </div>
        ";
        }
        // line 222
        yield "
        ";
        // line 223
        if (( !Twig\Extension\CoreExtension::testEmpty(($context["web_server"] ?? null)) || ($context["show_php_info"] ?? null))) {
            // line 224
            yield "          <div class=\"card mt-4\">
            <div class=\"card-header p-0\">
              <button class=\"accordion-button collapsed\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#homeWebServerContent\" aria-expanded=\"false\" aria-controls=\"homeWebServerContent\">
                <svg class=\"home-card-icon\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.7\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\">
                  <rect x=\"3.5\" y=\"4\" width=\"17\" height=\"16\" rx=\"2\"/>
                  <path d=\"M3.5 9h17M7 6.5h.01M10 6.5h.01M8 14h8M8 17h5\"/>
                </svg>
                <span>";
yield _gettext("Web server");
            // line 231
            yield "</span>
              </button>
            </div>
            <ul class=\"list-group list-group-flush collapse\" id=\"homeWebServerContent\">
              ";
            // line 235
            if ( !Twig\Extension\CoreExtension::testEmpty(($context["web_server"] ?? null))) {
                // line 236
                yield "                ";
                if ( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["web_server"] ?? null), "software", [], "any", false, false, false, 236))) {
                    // line 237
                    yield "                <li class=\"list-group-item\">
                  ";
                    // line 238
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["web_server"] ?? null), "software", [], "any", false, false, false, 238), "html", null, true);
                    yield "
                </li>
                ";
                }
                // line 241
                yield "                <li class=\"list-group-item\" id=\"li_mysql_client_version\">
                  ";
yield _gettext("Database client version:");
                // line 243
                yield "                  ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["web_server"] ?? null), "database", [], "any", false, false, false, 243), "html", null, true);
                yield "
                </li>
                <li class=\"list-group-item\">
                  ";
yield _gettext("PHP extension:");
                // line 247
                yield "                  ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["web_server"] ?? null), "php_extensions", [], "any", false, false, false, 247));
                foreach ($context['_seq'] as $context["_key"] => $context["extension"]) {
                    // line 248
                    yield "                    ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["extension"], "html", null, true);
                    yield "
                    ";
                    // line 249
                    yield nexadb\Html\Generator::showPHPDocumentation((("book." . $context["extension"]) . ".php"));
                    yield "
                  ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['extension'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 251
                yield "                </li>
                <li class=\"list-group-item\">
                  ";
yield _gettext("PHP version:");
                // line 254
                yield "                  ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["web_server"] ?? null), "php_version", [], "any", false, false, false, 254), "html", null, true);
                yield "
                </li>
              ";
            }
            // line 257
            yield "              ";
            if (($context["show_php_info"] ?? null)) {
                // line 258
                yield "                <li class=\"list-group-item\">
                  <a href=\"";
                // line 259
                yield nexadb\Url::getFromRoute("/phpinfo");
                yield "\" target=\"_blank\" rel=\"noopener noreferrer\">
                    ";
yield _gettext("Show PHP information");
                // line 261
                yield "                  </a>
                </li>
              ";
            }
            // line 264
            yield "            </ul>
          </div>
        ";
        }
        // line 267
        yield "
        

          <div class=\"card mt-4\">
            <div class=\"card-header p-0\">
              <button class=\"accordion-button collapsed\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#homeNexadbContent\" aria-expanded=\"false\" aria-controls=\"homeNexadbContent\">
                <svg class=\"home-card-icon\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.7\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\">
                  <path d=\"m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z\"/>
                  <path d=\"m4 7.5 8 4.5 8-4.5M12 12v9\"/>
                </svg>
                <span>nexadb</span>
              </button>
            </div>
            <ul class=\"list-group list-group-flush collapse\" id=\"homeNexadbContent\">
              <li id=\"li_pma_version\" class=\"list-group-item";
        // line 281
        yield ((($context["is_version_checked"] ?? null)) ? (" jsversioncheck") : (""));
        yield "\">
                ";
yield _gettext("Version information:");
        // line 283
        yield "                <span class=\"version\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["nexadb_version"] ?? null), "html", null, true);
        yield "</span>
              </li>
              <li class=\"list-group-item\">
                ";
        // line 286
        $___internal_parse_1_ = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 287
            yield "                  ";
yield _gettext("NexaDB is a fork of %s.");
            // line 288
            yield "                ";
            return; yield '';
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 286
        yield Twig\Extension\CoreExtension::sprintf($___internal_parse_1_, "<a href=\"https://github.com/phpmyadmin/phpmyadmin\" target=\"_blank\" rel=\"noopener noreferrer\">phpMyAdmin</a>");
        // line 289
        yield "              </li>
              <li class=\"list-group-item\">
                <a href=\"";
        // line 291
        yield nexadb\Html\MySQLDocumentation::getDocumentationLink("index");
        yield "\" target=\"_blank\" rel=\"noopener noreferrer\">
                  ";
yield _gettext("Documentation");
        // line 293
        yield "                </a>
              </li>
              <li class=\"list-group-item\">
                <a href=\"";
        // line 296
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(nexadb\Core::linkURL("https://www.nexadb.net/"), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener noreferrer\">
                  ";
yield _gettext("Official Homepage");
        // line 298
        yield "                </a>
              </li>
              <li class=\"list-group-item\">
                <a href=\"";
        // line 301
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(nexadb\Core::linkURL("https://www.nexadb.net/contribute/"), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener noreferrer\">
                  ";
yield _gettext("Contribute");
        // line 303
        yield "                </a>
              </li>
              <li class=\"list-group-item\">
                <a href=\"";
        // line 306
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(nexadb\Core::linkURL("https://www.nexadb.net/support/"), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener noreferrer\">
                  ";
yield _gettext("Get support");
        // line 308
        yield "                </a>
              </li>
              <li class=\"list-group-item\">
                <a href=\"";
        // line 311
        yield nexadb\Url::getFromRoute("/changelog");
        yield "\" target=\"_blank\">
                  ";
yield _gettext("List of changes");
        // line 313
        yield "                </a>
              </li>
              <li class=\"list-group-item\">
                <a href=\"";
        // line 316
        yield nexadb\Url::getFromRoute("/license");
        yield "\" target=\"_blank\">
                  ";
yield _gettext("License");
        // line 318
        yield "                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>

      ";
        // line 325
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["errors"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["error"]) {
            // line 326
            yield "        <div class=\"alert ";
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["error"], "severity", [], "any", false, false, false, 326) == "warning")) ? ("alert-warning") : ("alert-info"));
            yield "\" role=\"alert\">
          ";
            // line 327
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["error"], "severity", [], "any", false, false, false, 327) == "warning")) {
                // line 328
                yield "            ";
                yield nexadb\Html\Generator::getImage("s_attention", _gettext("Warning"));
                yield "
          ";
            } else {
                // line 330
                yield "            ";
                yield nexadb\Html\Generator::getImage("s_notice", _gettext("Notice"));
                yield "
          ";
            }
            // line 332
            yield "          ";
            yield nexadb\Sanitize::sanitizeMessage(CoreExtension::getAttribute($this->env, $this->source, $context["error"], "message", [], "any", false, false, false, 332));
            yield "
        </div>
      ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['error'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 335
        yield "    </div>
    
    <div class=\"row mb-3\">
      <div class=\"col-lg-12 col-12\">
        ";
        // line 339
        if ((($context["server"] ?? null) > 0)) {
            // line 340
            yield "          <div class=\"card mt-4\">
            <div class=\"card-header p-0\">
              <button class=\"accordion-button collapsed\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#homeProcessListContent\" aria-expanded=\"false\" aria-controls=\"homeProcessListContent\">
                <svg class=\"home-card-icon\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.7\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\">
                  <path d=\"M8 6h12M8 12h12M8 18h12\"/>
                  <circle cx=\"4\" cy=\"6\" r=\"1\"/>
                  <circle cx=\"4\" cy=\"12\" r=\"1\"/>
                  <circle cx=\"4\" cy=\"18\" r=\"1\"/>
                </svg>
                <span>Processo</span>
              </button>
            </div>
            <div class=\"collapse\" id=\"homeProcessListContent\">
              <div class=\"table-responsive\">
                <table class=\"table table-sm table-striped table-hover align-middle mb-0\">
                  <thead>
                    <tr>
                      <th scope=\"col\">";
yield _gettext("ID");
            // line 357
            yield "</th>
                      <th scope=\"col\">";
yield _gettext("User");
            // line 358
            yield "</th>
                      <th scope=\"col\">";
yield _gettext("Database");
            // line 359
            yield "</th>
                      <th scope=\"col\">";
yield _gettext("Time");
            // line 360
            yield "</th>
                      <th scope=\"col\">";
yield _gettext("Status");
            // line 361
            yield "</th>
                      <th scope=\"col\">";
yield _gettext("SQL query");
            // line 362
            yield "</th>
                    </tr>
                  </thead>
                  <tbody>
                    ";
            // line 366
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["process_list"] ?? null), "rows", [], "any", false, false, false, 366));
            $context['_iterated'] = false;
            foreach ($context['_seq'] as $context["_key"] => $context["process"]) {
                // line 367
                yield "                      <tr>
                        <td class=\"font-monospace text-end\">";
                // line 368
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["process"], "id", [], "any", false, false, false, 368), "html", null, true);
                yield "</td>
                        <td>";
                // line 369
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["process"], "user", [], "any", false, false, false, 369), "html", null, true);
                yield "</td>
                        <td>";
                // line 370
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((((CoreExtension::getAttribute($this->env, $this->source, $context["process"], "db", [], "any", false, false, false, 370) != "")) ? (CoreExtension::getAttribute($this->env, $this->source, $context["process"], "db", [], "any", false, false, false, 370)) : (_gettext("None"))), "html", null, true);
                yield "</td>
                        <td class=\"font-monospace text-end\">";
                // line 371
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["process"], "time", [], "any", false, false, false, 371), "html", null, true);
                yield "</td>
                        <td>";
                // line 372
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["process"], "state", [], "any", false, false, false, 372), "html", null, true);
                yield "</td>
                        <td class=\"font-monospace text-break\" dir=\"ltr\">";
                // line 373
                yield CoreExtension::getAttribute($this->env, $this->source, $context["process"], "info", [], "any", false, false, false, 373);
                yield "</td>
                      </tr>
                    ";
                $context['_iterated'] = true;
            }
            if (!$context['_iterated']) {
                // line 376
                yield "                      <tr>
                        <td colspan=\"6\" class=\"text-center text-body-secondary\">";
yield _gettext("No active processes");
                // line 377
                yield "</td>
                      </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['process'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 380
            yield "                  </tbody>
                </table>
              </div>
            </div>
          </div>
        ";
        }
        // line 386
        yield "      </div>
    </div>

  </div>

";
        // line 391
        if (($context["has_theme_manager"] ?? null)) {
            // line 392
            yield "  <div class=\"modal fade\" id=\"themesModal\" tabindex=\"-1\" aria-labelledby=\"themesModalLabel\" aria-hidden=\"true\">
    <div class=\"modal-dialog modal-xl\">
      <div class=\"modal-content\">
        <div class=\"modal-header\">
          <h5 class=\"modal-title\" id=\"themesModalLabel\">";
yield _gettext("nexadb Themes");
            // line 396
            yield "</h5>
          <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\" aria-label=\"";
yield _gettext("Close");
            // line 397
            yield "\"></button>
        </div>
        <div class=\"modal-body\">
          <div class=\"spinner-border\" role=\"status\">
            <span class=\"visually-hidden\">";
yield _gettext("Loading…");
            // line 401
            yield "</span>
          </div>
        </div>
        <div class=\"modal-footer\">
          <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">";
yield _gettext("Close");
            // line 405
            yield "</button>
          <a href=\"";
            // line 406
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(nexadb\Core::linkURL("https://www.nexadb.net/themes/"), "html", null, true);
            yield "#pma_";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::replace(($context["nexadb_major_version"] ?? null), ["." => "_"]), "html", null, true);
            yield "\" class=\"btn btn-primary\" rel=\"noopener noreferrer\" target=\"_blank\">
            ";
yield _gettext("Get more themes!");
            // line 408
            yield "          </a>
        </div>
      </div>
    </div>
  </div>
";
        }
        // line 414
        yield "
";
        // line 415
        yield ($context["config_storage_message"] ?? null);
        yield "
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "home/index.twig";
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
        return array (  895 => 415,  892 => 414,  884 => 408,  877 => 406,  874 => 405,  867 => 401,  860 => 397,  856 => 396,  849 => 392,  847 => 391,  840 => 386,  832 => 380,  824 => 377,  820 => 376,  812 => 373,  808 => 372,  804 => 371,  800 => 370,  796 => 369,  792 => 368,  789 => 367,  784 => 366,  778 => 362,  774 => 361,  770 => 360,  766 => 359,  762 => 358,  758 => 357,  738 => 340,  736 => 339,  730 => 335,  720 => 332,  714 => 330,  708 => 328,  706 => 327,  701 => 326,  697 => 325,  688 => 318,  683 => 316,  678 => 313,  673 => 311,  668 => 308,  663 => 306,  658 => 303,  653 => 301,  648 => 298,  643 => 296,  638 => 293,  633 => 291,  629 => 289,  627 => 286,  623 => 288,  620 => 287,  618 => 286,  611 => 283,  606 => 281,  590 => 267,  585 => 264,  580 => 261,  575 => 259,  572 => 258,  569 => 257,  562 => 254,  557 => 251,  549 => 249,  544 => 248,  539 => 247,  531 => 243,  527 => 241,  521 => 238,  518 => 237,  515 => 236,  513 => 235,  507 => 231,  497 => 224,  495 => 223,  492 => 222,  483 => 216,  480 => 215,  472 => 211,  464 => 207,  456 => 203,  448 => 199,  440 => 195,  432 => 191,  424 => 185,  414 => 178,  412 => 177,  407 => 174,  402 => 171,  394 => 165,  389 => 162,  376 => 160,  372 => 159,  363 => 153,  357 => 150,  353 => 149,  350 => 148,  348 => 147,  345 => 146,  338 => 141,  331 => 139,  329 => 138,  323 => 137,  319 => 136,  310 => 131,  306 => 127,  303 => 126,  298 => 124,  292 => 121,  288 => 120,  285 => 119,  283 => 118,  277 => 114,  267 => 107,  265 => 106,  262 => 105,  257 => 102,  250 => 98,  246 => 97,  240 => 93,  235 => 90,  228 => 88,  221 => 86,  219 => 85,  211 => 84,  207 => 83,  200 => 82,  196 => 81,  192 => 79,  187 => 77,  185 => 76,  178 => 73,  173 => 71,  167 => 68,  163 => 67,  159 => 65,  152 => 61,  148 => 60,  145 => 59,  142 => 58,  140 => 57,  137 => 56,  131 => 53,  127 => 52,  124 => 51,  122 => 50,  116 => 46,  103 => 36,  98 => 33,  96 => 28,  92 => 32,  89 => 29,  87 => 28,  81 => 24,  70 => 16,  67 => 15,  65 => 14,  58 => 10,  52 => 7,  47 => 5,  44 => 4,  40 => 2,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "home/index.twig", "C:\\xampp\\nexadb\\templates\\home\\index.twig");
    }
}
