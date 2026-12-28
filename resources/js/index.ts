import { definePlugin } from '@larahome/sdk'

export default definePlugin({
  id: 'tchoblond59/ssrollershutter',
  widgets: { shutter: () => import('./Widgets/SSRollerShutter.vue') },
  pages: { Settings: () => import('./Pages/Settings.vue') },
  title: item => item.name.replace(/^volet /i, '').replace(/^./, c => c.toUpperCase()),
})
