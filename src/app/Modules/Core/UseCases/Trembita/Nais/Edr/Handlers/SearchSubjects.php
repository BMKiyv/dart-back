<?php

namespace App\Modules\Core\UseCases\Trembita\Nais\Edr\Handlers;

class SearchSubjects extends AbstractSearchHandler
{
    private string $code;

    public function __construct(string $code)
    {
        $this->code = $code;
    }

    public function handle(): array
    {
        return $this->getSubjects($this->sendRequest($this->getRequestXmlData()));
    }

    protected function getRequestXmlData(): string
    {
        $config = config('trembita');

        return sprintf(
            '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:edr="http://nais.gov.ua/api/sevdeir/EDR" xmlns:xro="http://x-road.eu/xsd/xroad.xsd" xmlns:iden="http://x-road.eu/xsd/identifiers">
   <soapenv:Header>
      <edr:AuthorizationToken>%s</edr:AuthorizationToken>
      <xro:client iden:objectType="SUBSYSTEM">
         <iden:xRoadInstance>%s</iden:xRoadInstance>
         <iden:memberClass>%s</iden:memberClass>
         <iden:memberCode>%s</iden:memberCode>
         <iden:subsystemCode>%s</iden:subsystemCode>
      </xro:client>
      <xro:service iden:objectType="SERVICE">
         <iden:xRoadInstance>%s</iden:xRoadInstance>
         <iden:memberClass>%s</iden:memberClass>
         <iden:memberCode>%s</iden:memberCode>
         <iden:subsystemCode>%s</iden:subsystemCode>
         <iden:serviceCode>%s</iden:serviceCode>
      </xro:service>
      <xro:id>%s</xro:id>
      <xro:protocolVersion>%s</xro:protocolVersion>
   </soapenv:Header>
   <soapenv:Body>
      <edr:SearchSubjects2>
         <edr:code>%s</edr:code>
         <edr:limit>20</edr:limit>
      </edr:SearchSubjects2>
   </soapenv:Body>
</soapenv:Envelope>',
            $config['services']['edr']['authorization_token'],
            $config['subsystem']['xroad_instance'],
            $config['subsystem']['member_class'],
            $config['subsystem']['member_code'],
            $config['subsystem']['subsystem_code'],
            $config['services']['edr']['xroad_instance'],
            $config['services']['edr']['member_class'],
            $config['services']['edr']['member_code'],
            $config['services']['edr']['subsystem_code'],
            $config['services']['edr']['service_code'],
            $config['services']['edr']['xro_id'],
            $config['services']['edr']['protocol_version'],
            $this->code
        );
    }

    protected function getSubjects(string $rawXML): array
    {
        $simpleXml = new \SimpleXMLElement($rawXML);

        // Register the namespaces
        $simpleXml->registerXPathNamespace('soap11env', 'http://schemas.xmlsoap.org/soap/envelope/');
        $simpleXml->registerXPathNamespace('tns', 'http://nais.gov.ua/api/sevdeir/EDR');
        $simpleXml->registerXPathNamespace('xroad', 'http://x-road.eu/xsd/xroad.xsd');
        $simpleXml->registerXPathNamespace('id', 'http://x-road.eu/xsd/identifiers');

        $subjectInfoList = $simpleXml->xpath('//tns:SubjectInfo');

        $subjects = [];
        foreach ($subjectInfoList as $subjectInfo) {
            $tns = $subjectInfo->children('tns', true);

            $subject = [
                "id" => (string)$tns->id,
                "state" => (string)$tns->state,
                "state_text" => (string)$tns->state_text,
                "code" => (string)$tns->code,
                "name" => (string)$tns->name,
                "url" => (string)$tns->url
            ];

            $subjects[] = $subject;
        }

        return $subjects;
    }
}