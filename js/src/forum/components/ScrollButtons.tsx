import app from 'flarum/forum/app';
import Component from 'flarum/common/Component';
import Button from 'flarum/common/components/Button';
import ScrollListener from 'flarum/common/utils/ScrollListener';
import classList from 'flarum/common/utils/classList';
import DiscussionPage from 'flarum/forum/components/DiscussionPage';
import type PostStreamState from 'flarum/forum/states/PostStreamState';
import type Mithril from 'mithril';

export default class ScrollButtons extends Component {
  visible = false;
  scrollListener = new ScrollListener((top) => this.onscroll(top));

  oncreate(vnode: Mithril.VnodeDOM) {
    super.oncreate(vnode);

    this.scrollListener.start();
    this.scrollListener.update();
  }

  onremove(vnode: Mithril.VnodeDOM) {
    super.onremove(vnode);

    this.scrollListener.stop();
  }

  view() {
    const showTop = app.forum.attribute<boolean>('scrollToTopButton');
    const showBottom = app.forum.attribute<boolean>('scrollToBottomButton');

    if (!showTop && !showBottom) return null;

    return (
      <div className={classList('ScrollButtons', { 'is-visible': this.visible })}>
        {showTop && (
          <Button
            className="Button Button--icon ScrollButtons-button"
            icon="fas fa-angles-up"
            aria-label={app.translator.trans('datlechin-scroll-buttons.forum.scroll_buttons.scroll_to_top_button', {}, true)}
            onclick={() => this.scrollToTop()}
          />
        )}
        {showBottom && (
          <Button
            className="Button Button--icon ScrollButtons-button"
            icon="fas fa-angles-down"
            aria-label={app.translator.trans('datlechin-scroll-buttons.forum.scroll_buttons.scroll_to_bottom_button', {}, true)}
            onclick={() => this.scrollToBottom()}
          />
        )}
      </div>
    );
  }

  onscroll(top: number) {
    const visible = top > 50;

    if (visible !== this.visible) {
      this.visible = visible;
      m.redraw();
    }
  }

  scrollToTop() {
    const stream = this.stream();

    if (stream) {
      stream.goToFirst();
    } else {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  }

  scrollToBottom() {
    const stream = this.stream();

    if (stream) {
      stream.goToLast();
    } else {
      window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'smooth' });
    }
  }

  // A discussion loads its posts as it scrolls, so go through the post stream.
  stream(): PostStreamState | null {
    return app.current.matches(DiscussionPage) ? (app.current.get('stream') ?? null) : null;
  }
}
