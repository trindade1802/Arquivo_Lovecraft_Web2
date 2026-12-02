"""Teste local das listas, resumos e isolamento entre dois leitores descartáveis.

Execute com o servidor PHP local ativo. Nenhuma conta existente é alterada.
"""
import http.cookiejar
import json
import re
import secrets
import subprocess
from pathlib import Path
from urllib.error import HTTPError
from urllib.parse import urlencode
from urllib.request import Request, build_opener, HTTPCookieProcessor

ROOT=Path(__file__).resolve().parents[1]
PHP=r'C:\xampp\php\php.exe'
BASE='http://localhost:8000/'
PHP_FIXTURE=r'''
require getcwd() . '/app/inicio.php';
$data=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR);
if($data['action']==='create'){
 $result=[];
 foreach($data['accounts'] as $account){
  consultar('INSERT INTO usuarios (nome,email,senha_hash) VALUES (?,?,?)',['Leitor de teste', $account['email'], password_hash($account['password'],PASSWORD_DEFAULT)]);
  $result[]=['id'=>(int)banco()->lastInsertId(),'email'=>$account['email']];
 }
 echo json_encode($result);
}elseif($data['action']==='cleanup'){
 foreach($data['accounts'] as $account){
  if(!str_starts_with($account['email'],'leitor-teste-') || !str_ends_with($account['email'],'@example.invalid'))throw new RuntimeException('Conta de teste inválida');
  consultar('DELETE FROM usuarios WHERE id=? AND email=?',[$account['id'],$account['email']]);
 }
 echo '{}';
}
'''

def fixture(data):
    result=subprocess.run([PHP,'-r',PHP_FIXTURE],cwd=ROOT,input=json.dumps(data),text=True,capture_output=True,check=True)
    return json.loads(result.stdout)

class Reader:
    def __init__(self, account):
        self.opener=build_opener(HTTPCookieProcessor(http.cookiejar.CookieJar()))
        _,page=self.request('conta.php?modo=login')
        csrf=re.search(r'name="csrf" value="([^"]+)"',page).group(1)
        self.request('conta.php?modo=login',urlencode({'email':account['email'],'senha':account['password'],'csrf':csrf}).encode())
        _,page=self.request('lista.php')
        self.csrf=re.search(r'data-csrf="([^"]+)"',page).group(1)
    def request(self,route,data=None,headers=None):
        try:
            with self.opener.open(Request(BASE+route,data=data,headers=headers or {})) as response:return response.status,response.read().decode('utf-8')
        except HTTPError as error:return error.code,error.read().decode('utf-8')
    def api(self,action,data=None,expected=200,**query):
        headers={'Content-Type':'application/json','X-CSRF-Token':self.csrf} if data is not None else {}
        status,text=self.request('api.php?'+urlencode({'acao':action,**query}),None if data is None else json.dumps(data).encode(),headers)
        assert status==expected,(action,status,text)
        return json.loads(text)

accounts=[{'email':f'leitor-teste-{secrets.token_hex(10)}@example.invalid','password':secrets.token_urlsafe(22)} for _ in range(2)]
created=[]
try:
    created=fixture({'action':'create','accounts':accounts})
    first,second=(Reader(account) for account in accounts)
    catalog=first.api('catalogo')['obras'];assert len(catalog)>=3
    works=[item['id'] for item in catalog[:3]]
    assert all('imagem' in item and 'ano' in item for item in catalog)
    list_id=first.api('criar',{'nome':'Percurso de teste'},201)['id']
    other_id=second.api('criar',{'nome':'Lista de outro leitor'},201)['id']
    for work in works:first.api('adicionar',{'lista_id':list_id,'obra_id':work})
    first.api('estado',{'lista_id':list_id,'obra_id':works[0],'estado':'lido'})
    first.api('estado',{'lista_id':list_id,'obra_id':works[1],'estado':'lendo'})
    summary=first.api('listar')['listas'];assert len(summary)==1
    summary=summary[0]
    assert [int(summary[key]) for key in ('total','lidos','lendo','quero_ler')]==[3,1,1,1],summary
    assert len(summary['capas'])==3
    detail=first.api('detalhar',lista_id=list_id)
    assert len(detail['itens'])==3 and all('imagem' in item and 'categoria' in item and 'ano' in item for item in detail['itens'])
    first.api('detalhar',lista_id=other_id,expected=404)
    second.api('estado',{'lista_id':list_id,'obra_id':works[0],'estado':'lido'},404)
    first.api('renomear',{'lista_id':list_id,'nome':'Percurso atualizado'})
    assert first.api('detalhar',lista_id=list_id)['lista']['nome']=='Percurso atualizado'
    status,profile=first.request('conta.php')
    assert status==200 and 'conta-dashboard' in profile and 'foto-previa-status' in profile and 'Obras distintas' in profile
    assert not any(error in profile for error in ('Fatal error','Warning:'))
    first.api('remover',{'lista_id':list_id,'obra_id':works[2]})
    assert int(first.api('listar')['listas'][0]['total'])==2
    first.api('excluir',{'lista_id':list_id})
    assert first.api('listar')['listas']==[]
    print('OK: criação, adição, estado, progresso, capas, detalhes, renomeação, remoção, exclusão, painel de conta e isolamento entre leitores.')
finally:
    if created:fixture({'action':'cleanup','accounts':created})
    print('Contas de teste removidas.')
