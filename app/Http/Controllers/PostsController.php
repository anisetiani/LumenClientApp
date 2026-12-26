<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    // alamat Web Service (LumenServiceApp)
    private $baseUrl = 'http://localhost:8000';

    /**
     * Login ke Web Service, lalu kembalikan token JWT.
     */
    private function getToken()
    {
        $headers = ['Accept: application/json', 'Content-Type: application/json'];
        $data = json_encode([
            'email'    => 'user1@gmail.com',
            'password' => '12345678',
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $this->baseUrl . '/auth/login');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);
        curl_close($ch);

        $response = json_decode($result, true);

        return isset($response['token']) ? $response['token'] : null;
    }

    /**
     * Make request to the Web Service JSON with Get Request.
     *
     * @return view(HTML)
     */
    public function getRequestJson(Request $request)
    {
        $url = $this->baseUrl . '/posts';
        $headers = [
            'Accept: application/json',
            'Authorization: Bearer ' . $this->getToken(),
        ];

        // Initiate curl
        $ch = curl_init();
        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        // Set headers
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Execute
        $result = curl_exec($ch);
        // Closing
        curl_close($ch);

        // parse json response from request to be php object
        $response = json_decode($result, true);

        // jika response dibungkus pagination, ambil bagian data
        $results = isset($response['data']) ? $response['data'] : $response;
        if (!is_array($results)) {
            $results = [];
        }

        // return response()->json($response, 200);
        return view('posts/getRequestJson', ['results' => $results]);
    }

    /**
     * Make request to the Web Service JSON with Post Request.
     *
     * @return view(HTML)
     */
    public function postRequestJson(Request $request)
    {
        $url = $this->baseUrl . '/posts';
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->getToken(),
        ];
        $data = array(
            "title"   => "Ini adalah Title",
            "content" => "Ini adalah Content",
            "status"  => "published",
            "user_id" => "5"
        );

        // convert to JSON string
        // this because we use content-type application/json with raw body
        // if you use Post Data, dont convert to JSON string
        $dataJSON = json_encode($data);

        // Initiate curl
        $ch = curl_init();
        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        // Set headers
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Set post data
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJSON);
        // Execute
        $result = curl_exec($ch);
        // Closing
        curl_close($ch);

        // parse json response from request to be php object
        $response = json_decode($result, true);

        // return response()->json($response, 200);
        return view('posts/postRequestJson', ['result' => $response]);
    }

        /**
     * Ambil semua record post dari struktur XML (apa pun bentuk pembungkusnya).
     */
    private function findRows($node)
    {
        if (!is_array($node)) {
            return [];
        }

        // satu record post
        if (isset($node['id']) && isset($node['title'])) {
            return [$node];
        }

        $rows = [];
        foreach ($node as $child) {
            $rows = array_merge($rows, $this->findRows($child));
        }

        return $rows;
    }

    /**
     * Ubah field kosong dari XML (berbentuk array) menjadi string kosong.
     */
    private function cleanRow($row)
    {
        foreach ($row as $key => $value) {
            if (is_array($value)) {
                $row[$key] = '';
            }
        }

        return $row;
    }

    /**
     * Make request to the Web Service XML with Get Request.
     *
     * @return view(HTML)
     */
    public function getRequestXml(Request $request)
    {
        $url = $this->baseUrl . '/posts';
        $headers = [
            'Accept: application/xml',
            'Authorization: Bearer ' . $this->getToken(),
        ];

        // Initiate curl
        $ch = curl_init();
        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        // Set headers
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Execute
        $result = curl_exec($ch);
        // Closing
        curl_close($ch);

        // parse xml response from request to be php object
        $parsedXml = new \SimpleXMLElement($result);

        // restructure response
        $array = json_decode(json_encode($parsedXml), true);
        $response = array_map([$this, 'cleanRow'], $this->findRows($array));

        // return response()->json($response, 200);
        return view('posts/getRequestXml', ['results' => $response]);
    }

    /**
     * Make request to the Web Service XML with Post Request.
     *
     * @return view(HTML)
     */
        public function postRequestXml(Request $request)
    {
        $url = $this->baseUrl . '/posts';
        $headers = [
            'Accept: application/xml',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->getToken(),
        ];
        $data = array(
            "title"   => "Ini adalah Title XML",
            "content" => "Ini adalah Content XML",
            "status"  => "published",
            "user_id" => "5"
        );

        // Initiate curl
        $ch = curl_init();
        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        // Set headers
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Set post data (dikirim sebagai JSON, balasan tetap XML)
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        // Execute
        $result = curl_exec($ch);
        // Closing
        curl_close($ch);

        // parse xml response from request to be php object
        $parsedXml = new \SimpleXMLElement($result);

        // restructure response
        $array = json_decode(json_encode($parsedXml), true);
        $rows = array_map([$this, 'cleanRow'], $this->findRows($array));
        $response = count($rows) ? $rows[0] : [];

        // return response()->json($response, 200);
        return view('posts/postRequestXml', ['result' => $response]);
    }
}