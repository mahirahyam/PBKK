import assert from 'node:assert/strict'
const origin = process.env.SPLITBILL_TEST_URL || 'http://localhost:8096/'
const run = Date.now()
function client(name) {
  const jar = {}
  return async (page='', data=null) => {
    const headers = {cookie:Object.entries(jar).map(x=>x.join('=')).join('; '),referer:origin}
    const res = await fetch(origin+page,{headers,redirect:'manual',...(data?{method:'POST',body:new URLSearchParams([...Object.entries(data).flatMap(([k,v])=>[v].flat().map(item=>[k,item])),['csrf_test_name',jar.csrf_cookie_name]])}:{})})
    for(const cookie of res.headers.getSetCookie()){
      const [k,v]=cookie.split(';')[0].split('=')
      jar[k]=v
    }
    const html = await res.text()
    assert.ok(res.status<400 && (data?res.status===303||res.status===302:html.length>100),name+' '+page+' '+res.status+' '+html.slice(0,100))
    return html
  }
}
const a=client('Admin'), b=client('User'), extra=client('Tamu')
for (const [c,name] of [[a,'Admin'],[b,'User'],[extra,'Tamu']]){
  await c()
  await c('save',{action:'register',email:name+run+'@example.org',password:'Sample'+run,name})
  assert.match(await c(),/Buat grup/)
}
await a('save',{action:'create',name:'Demo'+run})
const group = await a('?page=grup')
const code = group.match(/<strong>([A-F0-9]{12})/)[1]
await b('save',{action:'join',code})
const email='Tamu'+run+'@example.org'
await b('save',{action:'add',email})
assert.doesNotMatch(await a('?page=grup'),/Tamu/)
await a('save',{action:'add',email})
assert.match(await a('?page=grup'),/Tamu/)
const form=await a('?page=expenses')
const [first,second]=[...form.matchAll(/name="participants\[\]" value="(\d+)"/g)].map(x=>x[1])
assert.ok(second)
const expense={action:'edit',module:'expenses',title:'Listrik',category:'Utilitas',amount:100001,date:'2026-12-14',member:first}
await a('save',{...expense,'participants[]':[first,second]})
assert.match(await a(),/100\.001/)
const bills=await b('?page=bills')
const id=bills.match(/value="submit".*?name="id" value="(\d+)"/)[1]
await b('save',{action:'submit',id})
assert.match(await a('?page=bills&status=Menunggu'),/Verifikasi/)
const pid=async()=> (await a('?page=bills')).match(/value="verify".*?name="id" value="(\d+)"/)[1]
await b('save',{action:'verify',id:await pid()})
assert.match(await a('?page=bills'),/Verifikasi/)
await b('save',{action:'cancel',id:await pid()})
assert.doesNotMatch(await a('?page=bills'),/Verifikasi/)
await b('save',{action:'submit',id})
await a('save',{action:'reject',id:await pid(),reason:'Cek ulang'})
assert.match(await b('?page=bills'),/Cek ulang/)
await b('save',{action:'submit',id})
await a('save',{action:'verify',id:await pid()})
assert.match(await b('?page=bills'),/Lunas/)
assert.match(await b('?page=laporan'),/50\.000/)
assert.match(await a('?page=laporan'),/100\.001/)
for (const c of [a,b]){

  assert.match(await c('pdf'),/^%PDF/)
}
assert.doesNotMatch(await b('?page=bills'),/Bayar tagihan ini/)
const original = await a('?page=expenses')
assert.match(original,/50\.001/)
assert.doesNotMatch(original,/edit=\d+/)
assert.doesNotMatch(await a('?page=expenses&category=Air'),/100\.001/)
await a('save',{...expense,title:'Air','participants[]':[first]})
const editId=(await a('?page=expenses')).match(/edit=(\d+)/)[1]
await b('save',{action:'create',name:'Other'})
await b('save',{action:'delete',module:'expenses',id:editId})
assert.doesNotMatch(await b('?page=expenses'),/100\.001/)
assert.match(await a('?page=expenses'),/200\.002/)
await a('save',{...expense,id:editId,amount:500,'participants[]':[first]})
assert.match(await a('?page=expenses'),/100\.501/)
await a('save',{action:'delete',module:'expenses',id:editId})
assert.match(await a('?page=expenses'),/100\.001/)
await a('save',{action:'logout'})
await a()
await a('save',{action:'login',email:'Admin'+run+'@example.org',password:'wrongpassword'})
assert.match(await a(),/kata sandi salah/)
await a('save',{action:'login',email:'Admin'+run+'@example.org',password:'Sample'+run})
assert.match(await a(),/100\.001/)
await b('save',{action:'join',code})
const both={'participants[]':[first,second]}
const custom={...expense,...both,mode:'custom',amount:60000,['value['+first+']']:10000,['value['+second+']']:50000}
await a('save',{...custom,amount:1})
assert.match(await a(),/100\.001/)
await a('save',custom)
await a('save',{...expense,amount:30000,member:second,'participants[]':first})
const net=(await b('?page=bills')).match(/name="token" value="([0-9a-f]{64})"/)[1]
await b('save',{action:'net',id:first,token:net})
assert.match(await a('?page=bills&status=Menunggu'),/Rp20\.000/)
await a('save',{action:'verify',id:await pid()})
await a('save',{...custom,mode:'percent',['value['+first+']']:40,['value['+second+']']:60})
assert.match(await a('?page=expenses'),/Rp36\.000/)
await a('save',{...custom,mode:'item',['item['+first+']']:'Soto',['item['+second+']']:'Bakso'})
assert.match(await a('?page=expenses'),/Bakso/)
await a('save',{action:'remove',id:second})
assert.match(await b('?page=grup'),/User \(saya\)/)
await a('save',{action:'transfer',id:second})
assert.doesNotMatch(await a('?page=grup'),/Tambah anggota/)
assert.match(await a('?page=aktivitas'),/menyerahkan/)
await extra('save',{action:'leave'})
assert.match(await extra(),/Mulai dengan grup/)
await extra('save',{action:'create',name:'Grup Arsip'})
await extra('save',{action:'theme',color:'#3355cc',icon:'🍜'})
assert.match(await extra('?page=grup'),/3355cc/)
await extra('save',{action:'archive'})
assert.match(await extra('?page=grup'),/Aktifkan lagi/)
await extra('save',{action:'restore'})
assert.match(await extra('?page=grup'),/Tambah anggota/)
await extra('save',{action:'profile',name:'Tes Profil',email:'Tamu'+run+'@example.org',current:'Sample'+run,password:'Baru'+run})
await extra('save',{action:'logout'})
await extra()
await extra('save',{action:'login',email:'Tamu'+run+'@example.org',password:'Baru'+run})
assert.match(await extra(),/Tes Profil/)
console.log('OK')
