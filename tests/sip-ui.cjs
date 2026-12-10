const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const {createRequire} = require('node:module');
const root = path.resolve(__dirname, '..');
const appRequire = createRequire(path.join(root, 'wordpress-app/sip-original/package.json'));
const {JSDOM, VirtualConsole} = appRequire('jsdom');
const build = path.join(root, '.cache/sip-build');
const manifest = JSON.parse(fs.readFileSync(path.join(build, '.vite/manifest.json')));
const code = fs.readFileSync(path.join(build, manifest['index.html'].file), 'utf8');
const wait = () => new Promise(r=>setTimeout(r,100));
const article = {id:701,slug:'test',title:'Проверка статьи',excerpt:'Описание',content:'Текст статьи',category:'Новости',tags:[],date:'10.12.2026',readTime:'5 мин',image:'',author:'Тест',authorAvatar:'Т',likes:0,views:0,comments:[]};
async function render(page, extra = '') {
  const errors=[]; const requests=[]; const vc=new VirtualConsole();
  vc.on('jsdomError',e=>{if(!e.message.includes('Not implemented'))errors.push(e.message);});
  const dom = new JSDOM('<div id="root"></div>',{url:'https://sip.test/'+(page==='home'?'':page+'/')+extra,runScripts:'outside-only',pretendToBeVisual:true,virtualConsole:vc});
  const w=dom.window;
  w.IntersectionObserver=class {observe(){}unobserve(){}disconnect(){}};
  w.scrollTo=()=>{};w.matchMedia=()=>({matches:false,addEventListener(){},removeEventListener(){}});w.alert=message=>{throw Error('Unexpected alert: '+message)};
  w.sipWP={api:'https://sip.test/wp-json/sip/v1/',nonce:'test',login:'/wp-login.php',logout:'/logout',register:'/register',recovery:'/reset',admin:'/wp-admin/',pages:Object.fromEntries(['home','blog','dashboard','calculator','services','marketplace'].map(p=>[p,'https://sip.test/'+(p==='home'?'':p+'/')])),settings:{site:{heroBadge:'Производство',heroTitle:'ТЕСТОВЫЙ ЗАГОЛОВОК',heroAccent:'из панелей',heroEnd:'для вас',heroLead:'Текст из админки',heroImage:'',phone:'+358 1234567',email:'test@example.test',address:'Адрес',whatsapp:'',privacy:'/privacy/',terms:'/terms/'}},articles:[article],preferences:{savedArticles:[],favoriteListings:[],avatarId:'bear',notifications:{}},profile:{id:1,name:'Тестовый пользователь',avatar:'ТП',registeredDate:'10.12.2026',articlesCount:0,totalLikes:0,totalComments:0,totalViews:0,discount:0,level:'Новичок',articles:[],listings:[],badges:[]}};
  w.fetch=async (url,options)=>{requests.push({url,body:JSON.parse(options.body)});return {ok:true,json:async()=>({savedArticles:[701],favoriteListings:[],avatarId:'bear',notifications:{}})};};
  w.eval(code);await wait();
  assert.ok(w.document.getElementById('root').textContent.trim(),page+' rendered');
  assert.deepEqual(errors,[],page+' has no React errors');
  return {dom,w,requests};
}
(async()=>{
  for(const page of ['home','blog','calculator','services','marketplace','dashboard']){
    const {dom,w}=await render(page);
    if(page==='home'){assert.match(w.document.body.textContent,/ТЕСТОВЫЙ ЗАГОЛОВОК/);assert.ok(w.document.querySelector('a[href="tel:+3581234567"]'));}
    console.log('PASS render:',page);dom.window.close();
  }
  const {dom,w,requests}=await render('blog','?sip_article=701');
  assert.match(w.document.body.textContent,/Текст статьи/,'article deep link');
  // Saved icon: use original article view button order identified by bookmark SVG.
  const bookmark=[...w.document.querySelectorAll('button')].find(b=>b.querySelector('svg.lucide-bookmark'));
  assert.ok(bookmark,'bookmark control exists');bookmark.click();await wait();
  assert.equal(requests[0].url,'https://sip.test/wp-json/sip/v1/preferences');
  assert.equal(requests[0].body.key,'savedArticles');assert.equal(requests[0].body.id,701);
  console.log('PASS: article deep link and server-backed bookmark');dom.window.close();
})().catch(e=>{console.error(e);process.exitCode=1;});
