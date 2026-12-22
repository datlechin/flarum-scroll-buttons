import Component from 'flarum/common/Component';
import ScrollListener from 'flarum/common/utils/ScrollListener';
import type PostStreamState from 'flarum/forum/states/PostStreamState';
import type Mithril from 'mithril';
export default class ScrollButtons extends Component {
    visible: boolean;
    scrollListener: ScrollListener;
    oncreate(vnode: Mithril.VnodeDOM): void;
    onremove(vnode: Mithril.VnodeDOM): void;
    view(): JSX.Element | null;
    onscroll(top: number): void;
    scrollToTop(): void;
    scrollToBottom(): void;
    stream(): PostStreamState | null;
}
