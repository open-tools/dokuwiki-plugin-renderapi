<?php

use dokuwiki\Extension\RemotePlugin;
use dokuwiki\Remote\AccessDeniedException;
use dokuwiki\Remote\RemoteException;

/**
 * DokuWiki Plugin renderapi (Remote Component)
 *
 * Offers the API call plugin.renderapi.render, which renders wiki text that
 * has not been saved, for example the live preview of an external editor.
 *
 * @license GPL 2 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author  Reinhold Kainhofer <reinhold@kainhofer.com>
 */
class remote_plugin_renderapi extends RemotePlugin
{
    /**
     * Render wiki text as XHTML, as if it were the content of the given page
     *
     * The text is not saved, and no draft or lock is created. Links and media
     * are resolved relative to the page. The result contains DokuWiki's
     * section edit markers, whose byte ranges map the output to the text.
     * By default edit permission on the page is required, because the call
     * works like an edit preview; the setting minperm can lower this to read
     * permission.
     *
     * @param string $text The wiki text to render
     * @param string $page The page the text belongs to
     * @return string The rendered XHTML
     * @throws AccessDeniedException if the user lacks the required permission on the page
     * @throws RemoteException if the page ID is empty
     */
    public function render($text, $page)
    {
        global $ID, $INFO;

        $page = cleanID($page);
        if ($page === '') {
            throw new RemoteException('Empty page ID', 131);
        }
        if ($this->getConf('minperm') === 'read') {
            if (auth_quickaclcheck($page) < AUTH_READ) {
                throw new AccessDeniedException('You are not allowed to read this page', 111);
            }
        } elseif (auth_quickaclcheck($page) < AUTH_EDIT) {
            throw new AccessDeniedException('You are not allowed to edit this page', 112);
        }

        $previousId = $ID;
        $previousInfo = $INFO;
        $ID = $page;
        $INFO = pageinfo();
        try {
            $info = [];
            return (string)p_render('xhtml', p_get_instructions(cleanText($text)), $info);
        } finally {
            $ID = $previousId;
            $INFO = $previousInfo;
        }
    }
}
