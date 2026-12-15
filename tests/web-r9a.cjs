const {chromium} = require('playwright-core')
const fs = require('node:fs')
const assert = require('node:assert/strict')
const path = require('node:path')
const fixtures = process.env.WEB_R9A_FIXTURES
const manifest = JSON.parse(fs.readFileSync('public/build/manifest.json'))
const errors = []
async function check() {
    const browser = await chromium.launch({channel:'chrome',headless:true})
    try {
        for (const width of [1366,390]) {
            const page = await browser.newPage({viewport:{width,height:844}})
            page.setDefaultTimeout(6000)
            page.on('pageerror', e=>errors.push(e.message.slice(0,120)))
            await page.route('**/*', route=>{
                const request = route.request()
                const pathname = new URL(request.url()).pathname
                if(request.resourceType()==='document' && /^\/[a-z]+$/.test(pathname))
                    return route.fulfill({path:path.join(fixtures,pathname+'.html'),contentType:'text/html'})
                if(pathname==='/@vite/client') return route.fulfill({contentType:'application/javascript',body:'',headers:{'access-control-allow-origin':'*'}})
                if(manifest[pathname.slice(1)]) return route.fulfill({path:path.join('public/build',manifest[pathname.slice(1)].file),headers:{'access-control-allow-origin':'*'}})
                if(/^\/build\/assets\/[\w.-]+\.(js|css)$/.test(pathname))
                    return route.fulfill({path:path.join('public',pathname),headers:{'access-control-allow-origin':'*'}})
                return route.fulfill({json:{}})
            })
            const button = name=>page.getByRole('button',{name,exact:true})
            for(const name of ['guest','student','landlord','admin','profile','all','properties','applications','accommodation','issued','signed']){
                try {
                    await page.goto('http://localhost/'+name)
                    await page.waitForFunction(()=>!!window.Alpine)
                    if(name==='profile'){
                        for(const i of [0,1]){
                            assert.equal(await button('Change profile picture').count(),0)
                            await button('Edit Profile').click()
                            const chooser = page.waitForEvent('filechooser')
                            await button('Change profile picture').click()
                            await (await chooser).setFiles({name:'test.png', mimeType:'image/png',buffer:Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=','base64')})
                            await page.waitForSelector('#hero-avatar-img[src^="blob:"]')
                            await button('Cancel').nth(i).click()
                            await page.waitForSelector('#hero-avatar-img[src^="blob:"]',{state:'detached'})
                            assert.equal(await page.locator('input[name=avatar]').inputValue(),'')
                        }
                    }
                    if(name==='all'){
                        await button('View Details').first().click()
                        await page.locator('summary:visible').filter({hasText:'End Tenancy'}).first().click()
                        const form=page.locator('form:has([name=confirm_end_tenancy]):visible').first()
                        assert.equal(await form.evaluate(f=>f.checkValidity()),false)
                        await form.locator('textarea').fill('Early exit')
                        await form.locator('[type=checkbox]').check()
                        assert.ok(await form.evaluate(f=>f.checkValidity()))
                    }
                    if(name==='properties'){
                        await page.getByRole('button',{name:/Rooms & Tenants/}).first().click()
                        await page.getByText('Edit room',{exact:true}).first().click()
                        await page.locator('form:has(button:text("Save room")) [name=room_name]').first().fill('East')
                        await page.keyboard.press('Escape')
                        await page.reload()
                    }
                    if(['properties','applications'].includes(name)){
                        await page.locator('button:visible').filter({hasText:'Verify Deposit'}).first().click()
                        if(name==='properties') await button('Reject Slip').first().click()
                        const notes=page.locator('textarea[name=notes]:visible').first()
                        await notes.fill('Reference missing')
                        assert.equal(await notes.evaluate(n=>new FormData(n.form).get('notes')),'Reference missing')
                    }
                    if(['issued','signed'].includes(name)){
                        await page.emulateMedia({media:'print'})
                        assert.ok(await page.locator('article').isVisible())
                        assert.ok(!await button('Print / Save as PDF').isVisible())
                        const pdf=await page.pdf({format:'A4'})
                        assert.ok(pdf.length>10000)
                        fs.writeFileSync(path.join(fixtures,name+width+'.pdf'),pdf)
                        await page.emulateMedia({media:'screen'})
                    }
                    const overflow=await page.evaluate(()=>document.documentElement.scrollWidth-innerWidth)
                    assert.ok(overflow<=1,'overflow '+overflow)
                    console.log(width,name,'OK')
                } catch(e){console.log(width,name,e.message.slice(0,300));process.exitCode=1}
            }
            await page.close()
        }
        if(errors.length){console.log([...new Set(errors)].slice(0,8));process.exitCode=1}
    } finally {await browser.close()}
}
check()

