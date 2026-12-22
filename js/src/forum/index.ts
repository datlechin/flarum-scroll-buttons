import app from 'flarum/forum/app';
import ScrollButtons from './components/ScrollButtons';

app.initializers.add('datlechin-scroll-buttons', () => {
  app.beforeMount(() => {
    const container = document.createElement('div');

    document.querySelector('.App-content')?.appendChild(container);
    m.mount(container, ScrollButtons);
  });
});
