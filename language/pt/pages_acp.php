<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* @Traduzido por: http://phpbbportugal.com - segundo as normas do Acordo Ortográfico
*
* @copyright (c) 2014 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine
//
// Some characters you may want to copy&paste:
// ’ » “ ” …
//

$lang = array_merge($lang, array(
	// Manage page
	'ACP_PAGES_MANAGE'					=> 'Gerir Páginas Personalizadas',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'A partir desta página, pode adicionar, editar e excluir páginas personalizadas.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Criar páginas',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Usando o formulário abaixo, pode criar uma nova página personalizada para o seu Fórum.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Editar página',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Usando o formulário abaixo, pode modificar uma página personalizada existente no seu Fórum.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Nome',
	'ACP_PAGES_DESCRIPTION'				=> 'Descrição',
	'ACP_PAGES_ROUTE'					=> 'Route',
	'ACP_PAGES_TEMPLATE'				=> 'Template',
	'ACP_PAGES_ORDER'					=> 'Ordem',
	'ACP_PAGES_LINK'					=> 'Link',
	'ACP_PAGES_VIEW'					=> 'Ver página',
	'ACP_PAGES_VIEW_SAVED'	=> 'Ver a página guardada (abre num novo separador)',
	'ACP_PAGES_STATUS'					=> 'Estatuto',
	'ACP_PAGES_ALL_STATUSES'			=> 'Todos os estatutos',
	'ACP_PAGES_FILTER'					=> 'Filtrar',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Nenhuma página corresponde a estes filtros',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'O texto de pesquisa é demasiado longo. Encurte-o e tente novamente.',
	'ACP_PAGES_PUBLISHED'				=> 'Publicada',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Publicada (apenas membros)',
	'ACP_PAGES_PRIVATE'					=> 'Privada',
	'ACP_PAGES_EMPTY'					=> 'Não há páginas',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Reordenar links de páginas',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Escolha um local para o link e mova as suas páginas na ordem desejada. As alterações aplicam-se a este local quando guarda.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Atribua pelo menos duas páginas ao mesmo local do link para definir a sua ordem.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Tem alterações não guardadas.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Guardar ordem dos links',
	'ACP_PAGES_ORDER_SAVED'	=> 'A ordem dos links das páginas foi guardada.',
	'ACP_PAGES_ORDER_STALE'	=> 'Links de páginas ou a sua ordem alterada. Reveja a lista atual e tente novamente.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Cache de ícones das hiperligações das páginas',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Limpe a cache de ícones após adicionar, mudar o nome, mover ou remover ficheiros de imagem personalizados para as hiperligações das páginas.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Limpar a cache de ícones',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Tem a certeza que deseja eliminar esta página?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Página eliminada com sucesso.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'A página não pode ser eliminada.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Página criada com sucesso.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Página atualizada com sucesso.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'A página não pode ser editada.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Campo obrigatório em falta',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'A entrada não é única.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'A entrada tem caracteres inválidos.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Configurar página',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Acesso à página',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Aspeto da página',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Links para a página',
	'ACP_PAGES_FORM_TITLE'				=> 'Título da página',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (obrigatório)',
	'ACP_PAGES_FORM_DESC'				=> 'Descrição da página',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Apresentada na lista de páginas do ACP.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Mostrar a descrição ao passar o cursor sobre a hiperligação',
	'ACP_PAGES_FORM_ROUTE'				=> 'Caminho do URL da página',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'A última parte do URL da página, por exemplo, <samp>%1$s<strong>%2$s</strong></samp>. Utilize apenas letras, números, hífenes e sublinhados.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'o-seu-caminho',
	'ACP_PAGES_FORM_CONTENT'			=> 'Conteúdo da página',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Pré-visualização do conteúdo',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Esta pré-visualização mostra como está formatado o conteúdo do seu rascunho. Por motivos de segurança, as imagens e os conteúdos multimédia externos são substituídos por marcadores de posição e as funcionalidades interativas estão desativadas. O aspeto da página publicada pode variar consoante o modelo e o estilo do visitante.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Conteúdo multimédia incorporado',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'A gerar a pré-visualização…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'Não foi possível mostrar a pré-visualização.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'O rascunho é demasiado grande para ser pré-visualizado. O limite para a pré-visualização é de %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Tentar pré-visualizar novamente',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Na criação do conteúdo pode usar Markdown, BBCodes phpBB, smilies e URLs mágicos ou pode ativar o modo HTML. No modo HTML, Markdown, BBCodes, smilies e URLs mágicos não funcionam, mas pode usar qualquer sintaxe HTML válida. Tenha em atenção que este conteúdo será mostrado no Template HTML existente, pelo que não deve incluir DOCTYPE, HTML, BODY ou tags HEAD. No entanto podem ser usadas todas as outras tags de formatação HTML, incluindo IFRAME, SCRIPT, STYLE, EMBED, VIDEO, etc.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Processar Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Smileys',
	'ACP_PAGES_STATUS_LINKS'	=> 'Links automáticos',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Template da página',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Usar um modelo de página personalizado',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Modelos de páginas personalizadas com nomes <samp>pages_*.html</samp> podem ser adicionadas à pasta phpBB’s <samp>styles/*/template</samp>.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Os estilos instalados que suportam o modelo selecionado são indicados acima. Se o estilo do visitante não suportar o modelo escolhido, será apresentado o modelo predefinido, quando disponível.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Ficheiro em falta',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Todos os estilos instalados',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Indisponível em todos os estilos instalados',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Nenhum estilo instalado suporta o modelo guardado. Os visitantes veem o modelo predefinido se o seu estilo o suportar. A seleção guardada é mantida até escolher outro modelo.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Escolha um modelo de página compatível com um estilo instalado.',
	'ACP_PAGES_FORM_LINKS'				=> 'Localizações do link da página',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Escolha onde aparecem os links para esta página. Desmarque todas as caixas de selecção para remover todos os links para esta página.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Ícone da hiperligação da página',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Introduza o nome de um ícone de <a href="%s" target="_blank">Font Awesome</a>. Deixe o campo em branco para utilizar uma imagem personalizada correspondente ou o ícone predefinido de Pages.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Nenhum ícone correspondente na folha de estilo Font Awesome carregada.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Utilizar uma imagem personalizada',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Comece o nome do ficheiro de imagem com <samp>pages_</samp> e acrescente o valor do campo <strong>Caminho do URL da página</strong>. Utilize a extensão <samp>.svg</samp>, <samp>.png</samp> ou <samp>.gif</samp>. Por exemplo, se o caminho for <samp>%1$s</samp>, dê ao ficheiro SVG o nome <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Carregue a imagem para <samp>images/pages/all/</samp> na sua instalação do phpBB para a utilizar em todos os estilos. Para utilizar outra imagem num estilo específico, carregue-a para <samp>images/pages/&lt;style&gt;/</samp> e substitua <samp>&lt;style&gt;</samp> pelo nome da pasta desse estilo.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Depois de adicionar, mudar o nome, mover ou remover um ficheiro de imagem, aceda a <strong>%2$s</strong> e selecione <strong>%1$s</strong> para ver as alterações.',
	'ACP_PAGES_VISIBILITY'	=> 'Visibilidade da página',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'As páginas publicadas ficam disponíveis para o público selecionado. Apenas os administradores podem visualizar páginas privadas.',
	'ACP_PAGES_AUDIENCE'	=> 'Acesso à página',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Escolha quem pode aceder à página quando esta for publicada.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Todos',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Só utilizadores registados',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Título do navegador',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Escolha o formato do título apresentado nos separadores do navegador.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Título da página - Nome do sítio',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Nome do sítio - Título da página',
	'PARSE_HTML'						=> 'Processar HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Barra de navegação – antes das FAQ',
	'NAV_BAR_LINKS_AFTER'				=> 'Barra de navegação – depois das FAQ',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Barra de navegação – antes do caminho de navegação',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Barra de navegação – depois do caminho de navegação',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Rodapé – antes do fuso horário',
	'FOOTER_TIMEZONE_AFTER'				=> 'Rodapé – depois do fuso horário',
	'FOOTER_TEAMS_BEFORE'				=> 'Rodapé – antes da ligação à equipa',
	'FOOTER_TEAMS_AFTER'				=> 'Rodapé – depois da ligação à equipa',
	'QUICK_LINK_MENU_BEFORE'			=> 'Ligações rápidas – no topo do menu',
	'QUICK_LINK_MENU_AFTER'				=> 'Ligações rápidas – no fim do menu',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Barra de navegação',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Rodapé',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Ligações rápidas',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Outras localizações',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Antes das FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'Depois das FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Antes do caminho de navegação',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'Depois do caminho de navegação',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Antes do fuso horário',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'Depois do fuso horário',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Antes da ligação à equipa',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'Depois da ligação à equipa',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'No topo do menu',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'No fim do menu',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Antes do aviso de direitos de autor',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'Depois do aviso de direitos de autor',
));
