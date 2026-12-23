
/* -------------------- left-side categories -------------------- */

div.categories_outer_container
{
	float: left;
	width: 20%;   /* also update .page_container{margin-left} */
}
div.categories_container
{
	overflow: hidden;
	margin: 0;
	border: solid 1px #D0D0D0;
	padding: 1px;
}
div.categories
{
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bk3.png);
	padding: 0;
}

div.categories a
{
	display: block;
	margin-top: 1px;
	padding: 3px 5px;
}
div.categories a.first
{
	margin-top: 0;
}
div.categories a.selected
{
	padding: 2px 4px;
	border: solid 1px #CCCCCC;
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bk9.png);
}
div.categories a:hover
{
	padding: 2px 4px;
	border: solid 1px #CCCCCC;
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bk3.png);
}
div.categories .text
{
	margin-top: 1px;
	padding: 0px 5px;
	font-size: 11px;
	text-align: center;
}
div.categories .newgroup
{
	display: block;
	margin-top: 1px;
	border-top: solid 1px #D0D0D0;
}

/* -------------------- right-side content -------------------- */

.page_outer_container
{
	margin-left: 22%;   /* also update div.categories_container{width} */
}
.page_container
{
	border: solid 1px #A5BFF1;
	padding: 1px;
}

.page_container h1
{
	margin: 0;
	font-size: 1em;
	font-weight: bold;
	color: black;
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bk13.png);
	padding: 2px 5px;
}

.page_content
{
	padding: 7px 5px;
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bl9.png);
}

.page_content .option
{
	margin-top: 15px;
}
.page_content .option.first
{
	margin-top: 0;
}

.page_content .option h2
{
	clear: right;
	margin: 0;
	font-size: 1em;
	font-weight: bold;
	color: #404040;
	padding: 0;
	margin-bottom: 6px;
}
.page_content .option .box
{
	margin-bottom: 6px;
	text-align: justify;
}
.page_content .option .box.small,
.page_content .option td.small
{
	font-size: 11px;
	color: #707070;
}
.page_content .option .box.indent
{
	margin-left: 19px;
	margin-top: -4px;
}
.page_content .option td.indent
{
	padding-left: 19px;
}

.page_content .option td.leftcol
{
	width: 100px;
	padding-right: 10px;
	white-space: nowrap;
}
.page_content .option td.leftcol.topalign
{
	vertical-align: top;
	padding-top: 3px;
}

.page_container .buttons
{
	border-top: solid 1px #CCCCCC;
	padding: 6px;
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bl9.png);
	text-align: center;
}

h2.forumname
{
	font-weight: normal !important;
}

.signature_preview   /* sync with post.css:.post_signature */
{
	color: #808080;
	font-size: 11px;
	text-align: right;
	margin: 0px 0px 0px 5%;
	padding: 4px 0;
}

.page_content .plugin
{
	border-top: solid 1px #CCCCCC;
	padding: 3px 0;
}
.page_content .plugin.first
{
	border-top: none;
}
.page_content .plugin.oddcount
{
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bk2.png);
}
.page_content .plugin.disabled .name
{
	color: #404040;
	text-decoration: line-through;
}
.page_content .plugin .name
{
}
.page_content .plugin .actions
{
	float: right;
	margin-left: 10px;
}
.page_content .plugin .desc
{
	/*margin-left: 20px;*/
	font-size: 11px;
	color: #707070;
}
.page_content .plugin img.icon
{
	vertical-align: middle;
	margin: -1px 5px 1px 0;
}
.page_content .plugin .status_error
{
	margin-top: 2px;
}

.page_content table.plugininfo td
{
	vertical-align: top;
}

